const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const crypto = require('node:crypto');
const { pathToFileURL } = require('node:url');
const { chromium } = require(process.env.PLAYWRIGHT_MODULE || 'playwright');

const base = process.env.TIKETIN_URL || 'http://localhost:8084';
const capture = process.env.TIKETIN_SCREENSHOTS === '1';
const imageDirectory = 'screenshots';
const settings = Object.fromEntries(fs.readFileSync('.env', 'utf8').split(/\r?\n/)
    .map((line) => line.match(/^([\w.]+)\s*=\s*(.*?)\s*$/)).filter(Boolean)
    .map(([, key, value]) => [key, value]));
const password = settings['tiketin.demoPassword'];
const prefix = process.env.TIKETIN_EVENT_NAME || `Demo UAT ${Date.now()}`;
const email = `uat-${Date.now()}@tiketin.test`;
const checks = [];
const browserOptions = {
    executablePath: process.env.CHROME_EXE || undefined,
    headless: true,
};

async function verifyTicketPdf(bytes, expected, capture) {
    const modules = process.env.PDF_TEST_MODULES;
    if (!modules) return false;
    const { createCanvas } = require(path.join(modules, '@napi-rs/canvas'));
    const jsQR = require(path.join(modules, 'jsqr'));
    const pdfjs = await import(pathToFileURL(path.join(modules, 'pdfjs-dist/legacy/build/pdf.mjs')));
    const task = pdfjs.getDocument({ data: Uint8Array.from(bytes) });
    const pdf = await task.promise;
    try {
        assert.equal(pdf.numPages, 1);
        const page = await pdf.getPage(1);
        const viewport = page.getViewport({ scale: 1.75 });
        const canvas = createCanvas(Math.ceil(viewport.width), Math.ceil(viewport.height));
        const canvasContext = canvas.getContext('2d');
        await page.render({ canvas, canvasContext, viewport }).promise;
        const image = canvasContext.getImageData(0, 0, canvas.width, canvas.height);
        assert.equal(jsQR(image.data, image.width, image.height)?.data, expected);
        if (capture) fs.writeFileSync(path.join(imageDirectory, 'e-ticket-pdf.png'), canvas.toBuffer('image/png'));
        return true;
    } finally {
        await task.destroy();
    }
}

async function videoFixture(page, image) {
    const frame = await page.evaluate(async (source) => {
        const image = new Image();
        image.src = source;
        await image.decode();
        const canvas = document.createElement('canvas');
        canvas.width = 640;
        canvas.height = 480;
        const context = canvas.getContext('2d');
        context.fillStyle = '#fff';
        context.fillRect(0, 0, 640, 480);
        context.drawImage(image, 150, 70, 340, 340);
        const rgba = context.getImageData(0, 0, 640, 480).data;
        const luma = new Uint8Array(640 * 480);
        for (let pixel = 0; pixel < luma.length; pixel++) luma[pixel] = rgba[pixel * 4];
        let string = '';
        for (let start = 0; start < luma.length; start += 4096) {
            string += String.fromCharCode(...luma.subarray(start, start + 4096));
        }
        return btoa(string);
    }, image);
    const videoPath = path.resolve('writable', 'camera-fixture.y4m');
    const imageFrame = Buffer.concat([Buffer.from('FRAME\n'), Buffer.from(frame, 'base64'), Buffer.alloc(640 * 480 / 2, 128)]);
    fs.writeFileSync(videoPath, Buffer.concat([Buffer.from('YUV4MPEG2 W640 H480 F5:1 Ip A1:1 C420jpeg\n'), imageFrame, imageFrame]));
    return videoPath;
}

async function run() {
    if (capture) fs.mkdirSync(imageDirectory, { recursive: true });
    const browser = await chromium.launch(browserOptions);
    const contexts = [];
    const errors = [];
    const newPage = async (mobile = false) => {
        const context = await browser.newContext(mobile ? { viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true } : { viewport: { width: 1440, height: 1000 } });
        contexts.push(context);
        const page = await context.newPage();
        page.on('pageerror', (error) => errors.push(error.message));
        return page;
    };
    const open = async (page, route, expected = 200) => {
        const response = await page.goto(`${base}${route}`);
        assert.equal(response.status(), expected, `${route}: ${await page.title()}`);
    };
    const shot = async (page, name) => {
        if (!capture) return;
        await page.locator('img[loading="lazy"]').evaluateAll(images => {
            for (const image of images) image.loading = 'eager';
        });
        await page.screenshot({ path: path.join(imageDirectory, `${name}.png`), fullPage: true, animations: 'disabled' });
    };
    const input = (page, name) => page.locator(`[name="${name}"]:visible`).first();
    const fill = async (page, fields) => {
        for (const [name, value] of Object.entries(fields)) {
            const control = input(page, name);
            if (await control.evaluate((el) => el.tagName === 'SELECT')) await control.selectOption(String(value));
            else await control.fill(String(value));
        }
    };
    const text = async (page, text) => {
        await page.getByText(text, { exact: false }).filter({ visible: true }).first().waitFor();
    };
    const button = (page, name) => page.getByRole('button', { name, exact: true }).first();
    const pass = (id) => { checks.push(id); console.log(`PASS ${id}`); };
    const login = async (page, user, role, secret = password) => {
        await open(page, '/login');
        await fill(page, { email: user, password: secret });
        await button(page, 'Masuk').click();
        await page.waitForURL(`**/${role}/dashboard`);
    };
    const noOverflow = async (page) => {
        assert(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth + 1));
    };
    const submit = async (page, name, target) => {
        await button(page, name).click();
        if (target) await page.waitForURL(`**${target}`);
    };
    const download = async (page, label) => {
        const [file] = await Promise.all([page.waitForEvent('download'), page.getByRole('link', { name: label, exact: true }).first().click()]);
        return fs.readFileSync(await file.path());
    };
    try {
        const admin = await newPage();
        const customer = await newPage(true);
        const officer = await newPage(true);
        const organizer = await newPage();
        await open(admin, '/');
        await shot(admin, 'homepage-desktop');
        await admin.keyboard.press('Tab');
        assert.equal(await admin.evaluate(() => document.activeElement.className), 'skip-link');
        const tablet = await newPage();
        await tablet.setViewportSize({ width: 768, height: 1000 });
        await open(tablet, '/');
        await noOverflow(tablet);
        await open(customer, '/');
        await noOverflow(customer);
        await button(customer, 'Menu').click();
        await customer.getByRole('link', { name: 'Jelajahi event' }).first().waitFor();
        await button(customer, 'Menu').click();
        await shot(customer, 'homepage-mobile');
        pass('TC-48');
        if (capture) {
            await open(admin, '/events');
            await shot(admin, 'event-list');
        }
        await open(admin, '/login');
        await shot(admin, 'login');
        await fill(admin, { email: 'admin@tiketin.test', password: 'invalid password' });
        await submit(admin, 'Masuk', '/login');
        await text(admin, 'Email atau kata sandi tidak sesuai.');
        pass('TC-04');
        await login(admin, 'admin@tiketin.test', 'admin');
        pass('TC-03');
        await open(admin, '/admin/users');
        await shot(admin, 'user-management');
        await open(admin, '/admin/event-categories/new');
        await fill(admin, { category_name: prefix, description: 'Kategori demonstrasi alur penuh.' });
        await submit(admin, 'Simpan', '/admin/event-categories');
        await text(admin, prefix);

        await open(admin, '/admin/events/new');
        await shot(admin, 'event-create');
        const formOptions = async (name, label) => {
            const option = input(admin, name).locator('option').filter({ hasText: label }).first();
            return option.getAttribute('value');
        };
        const category = await formOptions('category_id', prefix);
        const owner = await formOptions('organizer_id', 'Penyelenggara Demo');
        const date = (offset) => new Date(Date.now() + offset * 86400000).toISOString().slice(0, 10);
        await fill(admin, { event_name: prefix, category_id: category, organizer_id: owner,
            description: 'Lokakarya demonstrasi untuk menguji pemesanan peserta.', event_date: date(30),
            start_time: '15:30', end_time: '17:30', venue: 'Ruang UAT', address: 'Surabaya', status: 'published' });
        const canvas = await admin.evaluate(() => {
            const element = document.createElement('canvas');
            element.width = 720;
            element.height = 415;
            const paint = element.getContext('2d');
            paint.fillStyle = '#123b72';
            paint.fillRect(0, 0, 720, 415);
            paint.fillStyle = '#ffffff';
            paint.font = 'bold 72px sans-serif';
            paint.fillText('LOKAKARYA', 48, 188);
            paint.fillStyle = '#f59e0b';
            paint.fillRect(48, 233, 624, 14);
            return element.toDataURL().split(',')[1];
        });
        if (base.endsWith(':8084')) {
            await admin.locator('input[type=file]').setInputFiles({ name: 'poster.png', mimeType: 'image/png', buffer: Buffer.from('invalid image') });
            await submit(admin, 'Simpan', '/admin/events/new');
            await text(admin, 'gambar yang valid');
            pass('TC-12');
        }
        await fill(admin, { event_name: prefix, category_id: category, organizer_id: owner,
            description: 'Lokakarya demonstrasi untuk menguji pemesanan peserta.', event_date: date(30),
            start_time: '15:30', end_time: '17:30', venue: 'Ruang UAT', address: 'Surabaya', status: 'published' });
        await admin.locator('input[type=file]').setInputFiles({ name: 'poster.png', mimeType: 'image/png', buffer: Buffer.from(canvas, 'base64') });
        await submit(admin, 'Simpan', '/admin/events');
        await open(admin, `/admin/events?q=${encodeURIComponent(prefix)}`);
        const edit = admin.getByRole('link', { name: `Edit ${prefix}`, exact: true });
        const eventId = (await edit.getAttribute('href')).split('/').pop();
        await shot(admin, 'event-management');
        await edit.click();
        await admin.getByAltText('Poster saat ini').waitFor();
        assert(await admin.getByAltText('Poster saat ini').evaluate((img) => img.complete && img.naturalWidth > 0));
        pass('TC-08');
        pass('TC-11');
        const officerId = await formOptions('officer', 'Petugas Tiket Demo');
        await fill(admin, { officer: officerId });
        await submit(admin, 'Tugaskan petugas', `/admin/events/${eventId}`);
        await text(admin, 'Penugasan diperbarui.');
        for (const [ticket, price, quota] of [['Regular', 75000, 12], ['VIP', 250000, 5]]) {
            await open(admin, '/admin/ticket-categories/new');
            await fill(admin, { event_id: eventId, ticket_name: ticket, price, quota, max_per_order: 5,
                sale_start: `${date(-1)}T09:00`, sale_end: `${date(28)}T19:00`, status: 'active' });
            await submit(admin, 'Simpan', '/admin/ticket-categories');
            await text(admin, 'Data disimpan.');
        }
        await open(admin, `/admin/ticket-categories?q=${encodeURIComponent(prefix)}`);
        await shot(admin, 'ticket-management');
        pass('TC-13');
        await login(organizer, 'organizer@tiketin.test', 'organizer');
        await open(organizer, `/organizer/events/${eventId}`);
        await fill(organizer, { venue: 'Studio UAT Surabaya' });
        await submit(organizer, 'Simpan', '/organizer/events');
        await text(organizer, 'Data disimpan.');
        await open(organizer, '/organizer/dashboard');
        await shot(organizer, 'organizer-dashboard');
        pass('TC-09');

        if (base.endsWith(':8084')) {
            const secondEmail = `other-organizer-${Date.now()}@tiketin.test`;
            await open(admin, '/admin/users/new');
            const organizerRole = await formOptions('role_id', 'Penyelenggara');
            await fill(admin, { name: 'Penyelenggara Kedua', email: secondEmail, role_id: organizerRole, status: 'active', password });
            await submit(admin, 'Simpan', '/admin/users');
            const secondOrganizer = await newPage();
            await login(secondOrganizer, secondEmail, 'organizer');
            await open(secondOrganizer, `/organizer/events/${eventId}`, 404);
            await open(secondOrganizer, '/organizer/reports');
            assert.equal(await input(secondOrganizer, 'event').locator('option').filter({ hasText: prefix }).count(), 0);
            assert.equal(await secondOrganizer.locator('table').filter({ hasText: prefix }).count(), 0);
            pass('TC-10');
            await open(admin, `/admin/users?q=${encodeURIComponent(secondEmail)}`);
            const account = admin.locator('tbody tr').filter({ hasText: secondEmail });
            admin.once('dialog', (dialog) => dialog.accept());
            await account.getByRole('button', { name: 'Nonaktifkan' }).click();
            await text(admin, 'Perubahan disimpan.');
            await secondOrganizer.goto(`${base}/organizer/dashboard`);
            await secondOrganizer.waitForURL('**/login');
            await fill(secondOrganizer, { email: secondEmail, password });
            await submit(secondOrganizer, 'Masuk', '/login');
            await text(secondOrganizer, 'Email atau kata sandi tidak sesuai.');
            pass('TC-06');
            await open(admin, '/admin/users?role=admin');
            admin.once('dialog', (dialog) => dialog.accept());
            await admin.locator('tbody tr').filter({ hasText: 'admin@tiketin.test' }).getByRole('button', { name: 'Nonaktifkan' }).click();
            await text(admin, 'Super Admin aktif terakhir harus tetap aktif.');
        }

        await open(customer, '/register');
        await shot(customer, 'register');
        const registration = { name: 'Peserta Demonstrasi', email, password, confirmation: password };
        await fill(customer, registration);
        await submit(customer, 'Daftar', '/login');
        await text(customer, 'Akun berhasil dibuat.');
        pass('TC-01');
        await open(customer, '/register');
        await fill(customer, registration);
        await submit(customer, 'Daftar', '/register');
        await text(customer, 'Email sudah terdaftar.');
        pass('TC-02');
        await login(customer, email, 'customer');
        await shot(customer, 'customer-dashboard');
        await open(customer, '/admin/dashboard', 403);
        pass('TC-07');
        await open(customer, `/events?q=${encodeURIComponent(prefix)}&category=${category}&location=Surabaya&price=75000&sort=price`);
        await text(customer, prefix);
        assert.equal(await customer.locator('.event-card').count(), 1);
        pass('TC-14');
        pass('TC-15');
        if (base.endsWith(':8084')) {
            await open(organizer, `/events?q=${encodeURIComponent("Surabaya ' _ %")}`);
            assert.equal(await organizer.locator('.event-card').count(), 0);
            pass('TC-45');
            await open(organizer, `/events?q=${encodeURIComponent('<strong>UAT</strong>')}`);
            assert.equal(await input(organizer, 'q').inputValue(), '<strong>UAT</strong>');
            assert.equal(await organizer.locator('main strong').filter({ hasText: 'UAT' }).count(), 0);
            pass('TC-46');
        }
        const detail = customer.getByRole('link', { name: `Detail event: ${prefix}` });
        const eventHref = await detail.getAttribute('href');
        await detail.click();
        await text(customer, 'Studio UAT Surabaya');
        await open(organizer, new URL(eventHref).pathname);
        await shot(organizer, 'event-detail');
        await customer.getByRole('link', { name: 'Pilih tiket', exact: true }).click();
        const checkoutUrl = new URL(customer.url()).pathname;
        const regular = customer.locator('input[data-ticket]').first();
        const vip = customer.locator('input[data-ticket]').last();
        const regularId = await regular.getAttribute('data-ticket');
        const vipId = await vip.getAttribute('data-ticket');
        await regular.fill('1');
        await vip.fill('1');
        await fill(customer, {
            [`attendees[${regularId}][0][name]`]: 'Peserta Reguler Demo',
            [`attendees[${regularId}][0][email]`]: email,
            [`attendees[${vipId}][0][name]`]: 'Peserta VIP Demo',
            [`attendees[${vipId}][0][email]`]: email,
        });
        await noOverflow(customer);
        await shot(customer, 'booking');
        await submit(customer, 'Tinjau Pesanan', checkoutUrl);
        await text(customer, 'Rp330.000');
        await noOverflow(customer);
        await shot(customer, 'checkout');
        pass('TC-49');
        if (base.endsWith(':8084')) {
            await customer.locator('form[action$="/customer/bookings"]').evaluate((form) => {
                const amount = document.createElement('input');
                amount.type = 'hidden';
                amount.name = 'total_amount';
                amount.value = '1';
                form.append(amount);
            });
        }
        await submit(customer, 'Buat pesanan');
        await customer.waitForURL('**/customer/bookings/TKT-*');
        const bookingRoute = new URL(customer.url()).pathname;
        const bookingCode = bookingRoute.split('/').pop();
        await text(customer, 'Menunggu pembayaran');
        await text(customer, 'Rp330.000');
        pass('TC-20');
        await open(admin, `/admin/ticket-categories?q=${encodeURIComponent(prefix)}`);
        await admin.locator('tbody tr').filter({ hasText: 'Regular' }).getByText('Reservasi 1', { exact: false }).waitFor();
        pass('TC-21');
        await open(customer, '/customer/tickets');
        await text(customer, 'Tiket akan muncul di sini setelah pembayaran terverifikasi.');
        pass('TC-30');
        await open(customer, bookingRoute);
        await fill(customer, { method: 'qris' });
        await submit(customer, 'Buat pembayaran simulasi', bookingRoute);
        await text(customer, 'Percobaan pembayaran simulasi dibuat');
        await shot(customer, 'payment');
        pass('TC-16');
        await open(admin, '/admin/payments');
        const paymentRow = admin.locator('tbody tr').filter({ hasText: bookingCode });
        const reference = (await paymentRow.locator('td').first().innerText()).trim();
        if (base.endsWith(':8084')) {
            const payload = {
                event_id: crypto.randomBytes(32).toString('hex'), reference, amount: '1', currency: 'IDR', status: 'Paid',
            };
            const signed = JSON.stringify(payload);
            const call = async (signature) => admin.request.post(`${base}/webhooks/payment`, { data: signed, headers: { 'Content-Type': 'application/json', 'X-Tiketin-Signature': signature } });
            assert.equal((await call('invalid')).status(), 401);
            pass('TC-25');
            const signature = crypto.createHmac('sha256', settings['tiketin.simulatorSecret']).update(signed).digest('hex');
            assert.equal((await call(signature)).status(), 422);
            pass('TC-26');
        }
        await paymentRow.getByRole('button', { name: 'Kirim callback' }).click();
        await text(admin, 'Hasil simulasi: settled');
        await open(customer, bookingRoute);
        await text(customer, 'Tiket yang diterbitkan');
        await open(admin, `/admin/ticket-categories?q=${encodeURIComponent(prefix)}`);
        await admin.locator('tbody tr').filter({ hasText: 'Regular' }).getByText('Reservasi 0 · Terjual 1', { exact: false }).waitFor();
        const receipt = await download(customer, 'Unduh bukti transaksi');
        assert.equal(receipt.subarray(0, 5).toString(), '%PDF-');
        await shot(customer, 'payment-success');
        pass('TC-23');
        pass('TC-29');
        await open(customer, '/customer/bookings');
        await shot(customer, 'booking-history');
        await open(customer, '/customer/tickets');
        assert.equal(await customer.locator('.issued-ticket').count(), 2);
        const qrImages = await customer.locator('img[alt="Kode QR untuk check-in"]').evaluateAll((imgs) => imgs.map((img) => img.src));
        assert.equal(new Set(qrImages).size, 2);
        pass('TC-31');
        pass('TC-32');
        await shot(customer, 'my-tickets');
        const ticketPdf = await download(customer, 'Unduh PDF');
        assert.equal(ticketPdf.subarray(0, 5).toString(), '%PDF-');
        assert(ticketPdf.includes(Buffer.from('/Subtype /Image')));
        const ticketLink = await customer.getByRole('link', { name: 'Unduh PDF', exact: true }).first().getAttribute('href');
        const ticketCode = new URL(ticketLink).pathname.split('/').at(-2);
        const pdfModules = process.env.PDF_TEST_MODULES;
        if (pdfModules) {
            const { createCanvas, loadImage } = require(path.join(pdfModules, '@napi-rs/canvas'));
            const jsQR = require(path.join(pdfModules, 'jsqr'));
            const image = await loadImage(qrImages[0]);
            const canvas = createCanvas(image.width, image.height);
            const context = canvas.getContext('2d');
            context.drawImage(image, 0, 0);
            const decoded = jsQR(context.getImageData(0, 0, image.width, image.height).data, image.width, image.height);
            assert.match(decoded?.data ?? '', /^[a-f0-9]{64}$/);
            assert(await verifyTicketPdf(ticketPdf, decoded.data, capture));
            pass('TC-33');
        }
        const otherCustomer = await newPage();
        await login(otherCustomer, 'customer@tiketin.test', 'customer');
        await open(otherCustomer, new URL(ticketLink).pathname, 404);
        pass('TC-34');
        await login(officer, 'officer@tiketin.test', 'officer');
        await shot(officer, 'officer-dashboard');
        pass('TC-05');
        await open(officer, `/officer/scanner?event=${eventId}`);
        await noOverflow(officer);
        await shot(officer, 'qr-scanner');
        if (base.endsWith(':8084')) {
            await fill(officer, { token: 'manually-entered-unknown-ticket' });
            await submit(officer, 'Validasi tiket', `/officer/scanner?event=${eventId}`);
            await text(officer, 'Tiket Tidak Ditemukan');
            pass('TC-37');
            const wrongEvent = await input(officer, 'event').locator('option').first().getAttribute('value');
            assert.notEqual(wrongEvent, eventId);
            await open(officer, `/officer/scanner?event=${wrongEvent}`);
            await fill(officer, { token: ticketCode });
            await submit(officer, 'Validasi tiket', `/officer/scanner?event=${wrongEvent}`);
            await text(officer, 'Tiket Tidak Sesuai Event');
            pass('TC-38');
            await open(officer, '/officer/scanner?event=2', 403);
            pass('TC-39');
            await open(officer, `/officer/scanner?event=${eventId}`);
        }
        await fill(officer, { token: ticketCode });
        await submit(officer, 'Validasi tiket', `/officer/scanner?event=${eventId}`);
        await text(officer, 'Tiket Valid:');
        await shot(officer, 'qr-validation-success');
        pass('TC-35');
        await fill(officer, { token: ticketCode });
        await submit(officer, 'Validasi tiket', `/officer/scanner?event=${eventId}`);
        await text(officer, 'Tiket Sudah Digunakan');
        await shot(officer, 'qr-validation-rejected');
        pass('TC-36');
        if (base.endsWith(':8084')) {
            await button(officer, 'Buka kamera').click();
            await text(officer, 'Kamera tidak tersedia');
        }
        if (process.env.TIKETIN_VIRTUAL_CAMERA === '1') {
            const fixture = await videoFixture(customer, qrImages[1]);
            const cameraBrowser = await chromium.launch({ ...browserOptions,
                args: ['--use-fake-ui-for-media-stream', '--use-fake-device-for-media-stream', `--use-file-for-fake-video-capture=${fixture}`] });
            try {
                const context = await cameraBrowser.newContext({ viewport: { width: 390, height: 844 }, permissions: ['camera'] });
                const cameraPage = await context.newPage();
                cameraPage.on('pageerror', (error) => errors.push(error.message));
                await login(cameraPage, 'officer@tiketin.test', 'officer');
                await open(cameraPage, `/officer/scanner?event=${eventId}`);
                await button(cameraPage, 'Buka kamera').click();
                await text(cameraPage, 'Tiket Valid: Peserta Reguler Demo');
                await shot(cameraPage, 'qr-camera-success');
                console.log('PASS camera QR decoding with synthetic video input');
            } finally {
                await cameraBrowser.close();
                fs.unlinkSync(fixture);
            }
        }
        pass('TC-50');
        await open(admin, `/admin/reports?type=attendance&event=${eventId}`);
        await text(admin, 'Peserta VIP Demo');
        await text(admin, 'Sudah digunakan');
        await shot(admin, 'reports');
        const pdf = await download(admin, 'Unduh PDF');
        assert.equal(pdf.subarray(0, 5).toString(), '%PDF-');
        pass('TC-41');
        const xlsx = await download(admin, 'Unduh Excel');
        assert.equal(xlsx.subarray(0, 2).toString(), 'PK');
        assert(xlsx.includes(Buffer.from('xl/worksheets/sheet1.xml')));
        pass('TC-42');
        for (const type of ['events', 'sales', 'payments', 'revenue', 'categories', 'participants']) {
            await open(admin, `/admin/reports?type=${type}&event=${eventId}`);
            await admin.locator('table tbody').getByText(prefix, { exact: true }).first().waitFor();
            assert.equal((await download(admin, 'Unduh PDF')).subarray(0, 5).toString(), '%PDF-');
            assert((await download(admin, 'Unduh Excel')).includes(Buffer.from('xl/worksheets/sheet1.xml')));
        }
        await open(admin, '/admin/dashboard');
        await admin.locator('canvas[data-chart]').first().waitFor();
        await shot(admin, 'admin-dashboard');
        if (base.endsWith(':8084')) {
            const payload = JSON.stringify({
                event_id: crypto.createHash('sha256').update(`${reference}:Paid`).digest('hex'),
                reference, amount: '330000', currency: 'IDR', status: 'Paid',
            });
            const signature = crypto.createHmac('sha256', settings['tiketin.simulatorSecret']).update(payload).digest('hex');
            const webhook = await browser.newContext();
            try {
                const response = await webhook.request.post(`${base}/webhooks/payment`, { data: payload,
                    headers: { 'Content-Type': 'application/json', 'X-Tiketin-Signature': signature } });
                assert.equal(response.status(), 200);
                assert.deepEqual(await response.json(), { result: 'duplicate' });
            } finally {
                await webhook.close();
            }
            await open(admin, '/admin/payments');
            const retry = admin.locator('tbody tr').filter({ hasText: bookingCode });
            await retry.locator('select[name=result]').selectOption('Paid');
            await retry.getByRole('button', { name: 'Kirim callback' }).click();
            await text(admin, 'Hasil simulasi: duplicate');
            await open(customer, '/customer/tickets');
            assert.equal(await customer.locator('.issued-ticket').count(), 2);
            await text(customer, 'Sudah digunakan');
            pass('TC-27');
            const noCsrf = await customer.request.post(`${base}/customer/payments`, { form: { booking_code: bookingCode, method: 'qris' }, maxRedirects: 0 });
            assert.equal(noCsrf.status(), 403);
            pass('TC-44');
        }
        await button(customer, 'Menu').click();
        await button(customer, 'Peserta Demonstrasi').click();
        await submit(customer, 'Keluar', '/');
        await customer.goto(`${base}/customer/dashboard`);
        await customer.waitForURL('**/login');
        pass('TC-47');
        assert.deepEqual(errors, []);
        console.log('Browser UAT complete.');
        fs.writeFileSync(path.join('writable', 'browser-evidence.txt'), `${checks.join(', ')}\n`);
    } finally {
        for (const context of contexts) await context.close();
        await browser.close();
    }
}

run().catch((error) => {
    console.error(error);
    process.exitCode = 1;
});
