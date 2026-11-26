const assert = require('node:assert/strict');
const { execFileSync } = require('node:child_process');
const { randomBytes } = require('node:crypto');
const { mkdirSync, readFileSync } = require('node:fs');
const { chromium } = require('playwright-core');

const origin = process.env.SHOPEASE_URL || 'http://localhost:8082';
const screenshots = process.env.SHOPEASE_AUTH_SCREENSHOTS || 'writable/.local/auth-regression';
const credentials = Object.fromEntries(readFileSync(process.env.SHOPEASE_TEST_CREDENTIALS || 'writable/.local/demo-accounts.txt', 'utf8')
    .trim().split(/\r?\n/).map((line) => line.split('\t')));
const email = `auth-test-${randomBytes(5).toString('hex')}@example.test`;
const password = randomBytes(18).toString('hex');
const sessionName = 'shopease_w12_session';
const browserErrors = [];

async function visit(page, path, status = 200) {
    assert.equal((await page.goto(`${origin}${path}`)).status(), status, path);
}

async function submit(page, fields, status) {
    for (const [field, value] of Object.entries(fields)) {
        await page.locator(`#auth-${field}`).fill(value);
    }
    const response = page.waitForResponse((result) => result.request().method() === 'POST');
    await page.locator('main button[type="submit"]').click();
    assert.equal((await response).status(), status);
}

async function capture(page, name, fullPage = false) {
    await page.evaluate(() => document.fonts.ready);
    assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), name);
    await page.screenshot({ path: `${screenshots}/${name}.png`, fullPage });
}

async function freshPage(browser, viewport = { width: 1440, height: 1000 }) {
    const page = await browser.newPage({ viewport });
    page.on('pageerror', (error) => browserErrors.push(error.message));
    page.on('requestfailed', (request) => {
        const reason = request.failure().errorText;
        if (reason !== 'net::ERR_ABORTED') browserErrors.push(`${reason}: ${request.url()}`);
    });
    return page;
}

async function login(page, role, destination) {
    const address = `${role}@shopease.com`;
    assert.ok(credentials[address], `Missing demo credentials for ${role}`);
    await visit(page, '/login');
    await submit(page, { email: address, password: credentials[address] }, 303);
    await page.waitForURL(`${origin}${destination}`);
}

async function sessionCookie(page) {
    return (await page.context().cookies()).find((cookie) => cookie.name === sessionName);
}

async function run() {
    mkdirSync(screenshots, { recursive: true });
    const browser = await chromium.launch({ channel: 'chrome' });
    try {
        const page = await freshPage(browser);
        await visit(page, '/');
        assert.equal(await page.locator('#produk-terbaru .product-card').count(), 12);
        await capture(page, 'homepage-guest');
        await page.locator('.account-actions').getByRole('link', { name: 'Masuk' }).click();
        await page.waitForURL(`${origin}/login`);
        await capture(page, 'login');
        const show = page.getByRole('button', { name: 'Tampilkan kata sandi' });
        await show.focus();
        await page.keyboard.press('Space');
        assert.equal(await page.locator('#auth-password').getAttribute('type'), 'text');
        await page.getByRole('button', { name: 'Sembunyikan kata sandi' }).click();
        assert.equal(await page.locator('#auth-password').getAttribute('type'), 'password');
        await page.locator('main').getByRole('link', { name: 'Daftar' }).click();
        await page.waitForURL(`${origin}/register`);
        await capture(page, 'register', true);
        await page.getByRole('button', { name: 'Tampilkan konfirmasi kata sandi' }).click();
        assert.equal(await page.locator('#auth-password_confirm').getAttribute('type'), 'text');
        await page.getByRole('button', { name: 'Sembunyikan konfirmasi kata sandi' }).click();
        assert.equal(await page.locator('#auth-password_confirm').getAttribute('type'), 'password');

        await submit(page, {}, 422);
        assert.equal(await page.locator('[aria-invalid="true"]').count(), 4);
        console.log('PASS TC-06: all four required registration fields show errors.');
        const registration = {
            name: 'Pelanggan Uji', email, phone: '08123456789', address: 'Alamat pengujian',
            password, password_confirm: password,
        };
        for (const [id, changes, field, message] of [
            ['03', { email: 'invalid' }, 'email', 'Masukkan alamat email yang valid.'],
            ['04', { password: 'short', password_confirm: 'short' }, 'password', 'Kata sandi minimal 8 karakter.'],
            ['05', { password_confirm: 'incorrect' }, 'password_confirm', 'Konfirmasi kata sandi tidak sama.'],
        ]) {
            await submit(page, { ...registration, ...changes }, 422);
            assert.equal(await page.locator(`#auth-${field}-error`).innerText(), message);
            assert.equal(await page.locator('#auth-name').inputValue(), registration.name);
            assert.equal(await page.locator('#auth-password').inputValue(), '');
            assert.equal(await page.locator('#auth-password_confirm').inputValue(), '');
            console.log(`PASS TC-${id}: ${message}`);
        }
        await capture(page, 'registration-validation', true);
        await page.locator('main form').evaluate((form) => {
            const role = document.createElement('input');
            Object.assign(role, { type: 'hidden', name: 'role', value: 'admin' });
            form.append(role);
        });
        await submit(page, { ...registration, email: email.toUpperCase() }, 303);
        await page.waitForURL(`${origin}/login`);
        await page.getByRole('status').getByText('Registrasi berhasil. Silakan login.').waitFor();
        await capture(page, 'registration-success');
        console.log('PASS TC-01: registration redirected with a success notice.');

        await visit(page, '/register');
        await submit(page, registration, 422);
        assert.equal(await page.locator('#auth-email-error').innerText(), 'Email sudah terdaftar.');
        console.log('PASS TC-02: duplicate rejected using normalized email.');

        await visit(page, '/login');
        await submit(page, { email, password: 'wrong-password' }, 401);
        assert.equal(await page.getByRole('alert').innerText(), 'Email atau password salah.');
        await capture(page, 'login-failed');
        console.log('PASS TC-08: incorrect password rejected.');
        await submit(page, { email: `unknown-${email}`, password: 'wrong-password' }, 401);
        assert.equal(await page.getByRole('alert').innerText(), 'Email atau password salah.');
        console.log('PASS TC-09: unknown email shows the same error.');

        const before = await sessionCookie(page);
        await submit(page, { email, password }, 303);
        await page.waitForURL(`${origin}/`);
        const after = await sessionCookie(page);
        assert.ok(before && after && before.value !== after.value);
        assert.equal(after.httpOnly, true);
        assert.equal(after.sameSite, 'Lax');
        console.log('PASS TC-07, TC-29: customer redirected home; session ID changed and cookie flags verified.');
        const account = page.locator('.account-menu summary');
        assert.match(await account.innerText(), /Pelanggan Uji/);
        await account.focus();
        await page.keyboard.press('Enter');
        await page.locator('.account-menu').getByRole('button', { name: 'Keluar' }).waitFor();
        await capture(page, 'homepage-authenticated');
        await page.keyboard.press('Escape');
        assert.equal(await page.locator('.account-menu').getAttribute('open'), null);
        assert.equal(await account.evaluate((element) => element === document.activeElement), true);
        console.log('PASS TC-27: authenticated dropdown, name, logout and keyboard behavior.');
        await visit(page, '/admin', 403);
        await page.getByRole('heading', { name: 'Akses ditolak' }).waitFor();
        await capture(page, 'unauthorized-access');
        await visit(page, '/operator', 403);
        console.log('PASS TC-14, TC-15, TC-21: customer denied both dashboards after submitting role=admin.');

        const guest = await freshPage(browser);
        for (const path of ['/admin', '/operator']) {
            await visit(guest, path);
            assert.equal(guest.url(), `${origin}/login`);
            await guest.getByRole('alert').getByText('Silakan login terlebih dahulu.').waitFor();
        }
        console.log('PASS TC-12, TC-13: guest redirected to login from both dashboards.');
        for (const path of ['/login', '/register', '/logout']) {
            const rejected = await guest.request.post(`${origin}${path}`, { form: {} });
            assert.equal(rejected.status(), 403, path);
        }
        console.log('PASS TC-20: POST without CSRF rejected on login, registration and logout.');

        const admin = await freshPage(browser);
        const operator = await freshPage(browser);
        const customer = await freshPage(browser);
        await login(customer, 'customer', '/');
        await customer.locator('.account-menu summary').getByText('Customer Demo').waitFor();
        for (const path of ['/login', '/register']) {
            await visit(customer, path);
            assert.equal(customer.url(), `${origin}/`);
        }
        for (const [accountPage, role, own, other, title] of [
            [admin, 'admin', '/admin', '/operator', 'Dashboard Admin'],
            [operator, 'operator', '/operator', '/admin', 'Dashboard Operator'],
        ]) {
            await login(accountPage, role, own);
            await accountPage.getByRole('heading', { name: title }).waitFor();
            assert.match(await accountPage.locator('main').innerText(), new RegExp(`Peran akun: ${title.split(' ')[1]}`));
            await accountPage.locator('.account-menu summary').click();
            assert.equal(await accountPage.locator('.account-menu').getByRole('link', { name: title }).getAttribute('href'), `${origin}${own}`);
            await accountPage.keyboard.press('Escape');
            await capture(accountPage, `${role}-dashboard`);
            await visit(accountPage, other, 403);
            for (const path of ['/login', '/register']) {
                await visit(accountPage, path);
                assert.equal(accountPage.url(), `${origin}${own}`);
            }
        }
        console.log('PASS TC-10, TC-11, TC-16, TC-17: each staff role reached its own dashboard only.');

        const adminSession = await sessionCookie(admin);
        const noCsrf = await admin.request.post(`${origin}/logout`, { form: {} });
        assert.equal(noCsrf.status(), 403);
        await visit(admin, '/admin');
        const getLogout = await admin.request.get(`${origin}/logout`, { maxRedirects: 0 });
        assert.equal(getLogout.status(), 404);
        await visit(admin, '/admin');
        console.log('PASS TC-30: GET logout returned 404 and left the session intact.');
        await submit(admin, {}, 303);
        await admin.waitForURL(`${origin}/login`);
        await admin.getByRole('status').getByText('Anda berhasil logout.').waitFor();
        assert.notEqual((await sessionCookie(admin)).value, adminSession.value);
        await capture(admin, 'logout-success');
        await visit(admin, '/admin');
        assert.equal(admin.url(), `${origin}/login`);
        await admin.context().addCookies([adminSession]);
        await visit(admin, '/admin');
        assert.equal(admin.url(), `${origin}/login`);
        console.log('PASS TC-18, TC-19: logout notice shown; both fresh guest and prior session denied.');

        const mobile = await freshPage(browser, { width: 375, height: 812 });
        await visit(mobile, '/login');
        await capture(mobile, 'login-mobile', true);
        await mobile.locator('main').getByRole('link', { name: 'Daftar' }).click();
        await mobile.waitForURL(`${origin}/register`);
        await capture(mobile, 'register-mobile', true);
        for (const width of [320, 480, 768, 1024, 1120, 1440]) {
            await mobile.setViewportSize({ width, height: 812 });
            for (const path of ['/login', '/register']) {
                await visit(mobile, path);
                assert.ok(await mobile.evaluate(() => document.documentElement.scrollWidth <= innerWidth), `${path} at ${width}`);
            }
        }
        await mobile.locator('main').getByRole('link', { name: 'Kembali ke Beranda' }).click();
        await mobile.waitForURL(`${origin}/`);
        console.log('PASS TC-23, TC-24: both forms fit at 320–1440 px; links and password toggles work.');

        await visit(guest, '/login');
        const rateEmail = `rate-${email}`;
        for (let index = 0; index < 5; index++) {
            await submit(guest, { email: rateEmail, password: 'wrong-password' }, 401);
        }
        await submit(guest, { email: rateEmail, password: 'wrong-password' }, 429);
        await guest.getByRole('alert').getByText(/Terlalu banyak percobaan/).waitFor();
        console.log('PASS TC-28: sixth attempt received HTTP 429.');

        assert.deepEqual(browserErrors, [], 'unexpected browser errors');
        const accounts = Object.fromEntries(['customer', 'admin', 'operator'].map((role) => {
            const accountEmail = `${role}@shopease.com`;
            return [accountEmail, { role, password: credentials[accountEmail] }];
        }));
        accounts[email] = { role: 'customer', password, phone: registration.phone, address: registration.address };
        const database = execFileSync('php', ['tests/auth-database.php'], {
            encoding: 'utf8', input: JSON.stringify(accounts),
        });
        await evidence(page, 'ShopEase: pemeriksaan tabel users', database, 'database-users');
        console.log('PASS TC-22: database contains verified hashes and timestamps for the four test accounts.');
        const routes = execFileSync('php', ['spark', 'routes', '--no-color'], { encoding: 'utf8' });
        await evidence(page, 'php spark routes', routes, 'routes');
    } finally {
        await browser.close();
        execFileSync('php', ['tests/auth-database.php', '--cleanup'], { input: email, encoding: 'utf8' });
    }
}

async function evidence(page, title, output, filename) {
    await page.setContent('<meta charset="UTF-8"><body style="margin:36px;background:#10152a;color:#f8fafc;font:14px/1.6 monospace"><h1></h1><pre></pre>');
    await page.locator('h1').evaluate((node, value) => { node.textContent = value; }, title);
    await page.locator('pre').evaluate((node, value) => { node.textContent = value.trim(); }, output);
    await capture(page, filename);
}

run().catch((error) => {
    console.error(error);
    process.exitCode = 1;
});
