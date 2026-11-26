const assert = require('node:assert/strict');
const { execFileSync } = require('node:child_process');
const { randomBytes } = require('node:crypto');
const { existsSync, mkdirSync, readFileSync, rmSync } = require('node:fs');
const { chromium } = require('playwright-core');

const origin = process.env.SHOPEASE_URL || 'http://localhost:8082';
const previous = process.env.SHOPEASE_WEEK11_URL;
const screenshots = process.env.SHOPEASE_SCREENSHOTS || 'images';
const credentials = Object.fromEntries(readFileSync(
    process.env.SHOPEASE_TEST_CREDENTIALS || 'writable/.local/demo-accounts.txt', 'utf8',
).trim().split(/\r?\n/).map((line) => line.split('\t')));
const suffix = randomBytes(5).toString('hex');
const email = `product-test-${suffix}@example.test`;
const password = randomBytes(18).toString('hex');
const categoryName = `Kategori Uji ${suffix}`;
const productName = `Produk Uji ${suffix}`;
const base = '/admin/products';
const categories = '/admin/categories';
const inventory = '/admin/inventory';
const pageErrors = [];
const passed = new Set();

function pass(ids, evidence) {
    for (const id of ids) passed.add(id);
    console.log(`PASS ${ids.map((id) => `TC-${String(id).padStart(2, '0')}`).join(', ')}: ${evidence}`);
}

function sql(query) {
    return execFileSync(process.env.SHOPEASE_MYSQL || 'mysql', [
        '--batch', '--skip-column-names', '-u', process.env.SHOPEASE_MYSQL_USER || 'root', 'db_shopease', '-e', query,
    ], { encoding: 'utf8' }).replace(/\r\n/g, '\n').trim();
}

async function visit(page, path, status = 200) {
    const response = await page.goto(origin + path);
    assert.equal(response.status(), status, `${path}: ${response.status()}`);
}

async function capture(page, name) {
    await page.evaluate(async () => {
        await document.fonts.ready;
        const images = Array.from(document.images);
        for (const image of images) image.loading = 'eager';
        await Promise.all(images.map((image) => image.decode()));
    });
    assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), name);
    await page.screenshot({ path: `${screenshots}/${name}.png`, fullPage: true });
}

async function freshPage(browser, viewport = { width: 1360, height: 900 }) {
    const page = await browser.newPage({ viewport });
    page.setDefaultTimeout(10000);
    page.on('pageerror', (error) => pageErrors.push(error.message));
    return page;
}

async function clickPost(page, button, expected, path) {
    const response = page.waitForResponse((result) => result.request().method() === 'POST');
    await button.click();
    assert.equal((await response).status(), expected);
    if (path) await page.waitForURL(origin + path);
}

async function post(page, path, fields, files) {
    const token = await page.locator('input[name="shopease_csrf"]').first().inputValue();
    const data = { ...fields, shopease_csrf: token };
    let response;
    if (files) {
        const multipart = new FormData();
        for (const [name, value] of Object.entries(data)) multipart.set(name, String(value));
        for (const file of files) {
            multipart.append('images[]', new Blob([file.buffer], { type: file.mimeType }), file.name);
        }
        response = await page.request.post(origin + path, { multipart, maxRedirects: 0 });
    } else {
        response = await page.request.post(origin + path, { form: data, maxRedirects: 0 });
    }
    assert.equal(response.status(), 303, `${path}: ${response.status()}`);
    await page.goto(response.headers().location);
}

async function login(page, address, secret, destination) {
    await visit(page, '/login');
    await page.locator('#auth-email').fill(address);
    await page.locator('#auth-password').fill(secret);
    await clickPost(page, page.locator('main button[type=submit]'), 303, destination);
}

async function authCases(browser, guest) {
    const rejected = await guest.request.get(origin + base, { maxRedirects: 0 });
    assert.equal(rejected.status(), 302);
    assert.ok(rejected.headers().location.endsWith('/login'));
    pass([31], 'Guest redirected to login.');

    const customer = await freshPage(browser);
    await visit(customer, '/register');
    for (const [name, value] of Object.entries({ name: 'Pelanggan Uji', email, password, password_confirm: password })) {
        await customer.locator(`#auth-${name}`).fill(value);
    }
    await clickPost(customer, customer.locator('main button[type=submit]'), 303, '/login');
    assert.equal(sql(`SELECT role FROM users WHERE email = '${email}'`), 'customer');
    await login(customer, email, password, '/');
    pass([40], 'Registered a dedicated customer, then logged in through the existing form.');
    await visit(customer, base, 403);
    await capture(customer, 'unauthorized-access');
    pass([32], 'Customer received HTTP 403.');
    await customer.locator('.account-menu summary').click();
    await clickPost(customer, customer.locator('.account-menu').getByRole('button', { name: 'Keluar' }), 303, '/login');
    assert.equal(await customer.locator('.account-menu').count(), 0);
    await customer.close();
    pass([41], 'POST logout invalidated the customer session.');

    const admin = await freshPage(browser);
    const operator = await freshPage(browser);
    for (const [page, role] of [[admin, 'admin'], [operator, 'operator']]) {
        const address = `${role}@shopease.com`;
        assert.ok(credentials[address], `Missing demo credential for ${role}`);
        await login(page, address, credentials[address], `/${role}`);
        const snapshot = sql(`SELECT COUNT(*), (SELECT COUNT(*) FROM categories),
            SUM(status = 'tersedia'), SUM(status = 'tidak_tersedia'), SUM(stock BETWEEN 1 AND 5), SUM(stock = 0)
            FROM products`).split('\t').map(Number);
        assert.deepEqual((await page.locator('.management-stat dd').allTextContents()).map(Number), snapshot);
        await capture(page, `${role}-dashboard`);
        await page.getByRole('navigation', { name: 'Menu pengelolaan' }).getByRole('link', { name: 'Produk' }).click();
        assert.equal(page.url(), origin + base);
        pass([role === 'admin' ? 33 : 34], `${role} opened Product Management through its dashboard.`);
    }
    pass([30], 'All six cards on both dashboards matched independent MariaDB counts.');
    await visit(operator, '/admin', 403);
    pass([35], 'Operator could not open the Admin dashboard.');
    const unauthenticatedPost = await admin.request.post(origin + `${base}/store`, { form: {}, maxRedirects: 0 });
    assert.equal(unauthenticatedPost.status(), 403);
    pass([36], 'Management POST without CSRF received HTTP 403.');
    await visit(admin, `${base}/edit/2147483647`, 404);
    await visit(admin, `${base}/edit/9999999999999999999999`, 404);
    pass([37], 'Missing product returned HTTP 404.');
    return { admin, operator };
}

async function fixtures(page) {
    return Promise.all([['jpg', 'jpeg'], ['png', 'png'], ['webp', 'webp']].map(async ([extension, format], index) => {
        const mimeType = `image/${format}`;
        const base64 = await page.evaluate(({ mimeType, index }) => {
            const canvas = document.createElement('canvas');
            canvas.width = 240;
            canvas.height = 180;
            const drawing = canvas.getContext('2d');
            drawing.fillStyle = ['#4f46e5', '#3730a3', '#0f172a'][index];
            drawing.fillRect(0, 0, 240, 180);
            drawing.fillStyle = 'white';
            drawing.font = '24px sans-serif';
            drawing.fillText(`Gambar uji ${index + 1}`, 36, 96);
            const data = canvas.toDataURL(mimeType);
            if (!data.startsWith(`data:${mimeType};base64,`)) throw new Error(`Cannot encode ${mimeType}`);
            return data.split(',')[1];
        }, { mimeType, index });
        return { name: `uji.${extension}`, mimeType, buffer: Buffer.from(base64, 'base64') };
    }));
}

async function catalogCases(admin, operator, guest) {
    await visit(admin, categories);
    await capture(admin, 'category-list');
    await admin.getByRole('link', { name: 'Tambah Kategori' }).click();
    await capture(admin, 'category-create');
    await admin.locator('#catalog-name').fill(categoryName);
    await admin.locator('#catalog-description').fill('Kategori khusus pengujian.');
    await clickPost(admin, admin.getByRole('button', { name: 'Simpan Kategori' }), 303, categories);
    const categoryId = Number(sql(`SELECT id_category FROM categories WHERE name = '${categoryName}'`));
    assert.ok(categoryId > 0);
    pass([1], 'Created a dedicated category from the browser form.');
    await admin.getByRole('link', { name: `Ubah ${categoryName}` }).click();
    await capture(admin, 'category-edit');
    await admin.locator('#catalog-name').fill(`${categoryName} Baru`);
    await clickPost(admin, admin.getByRole('button', { name: 'Simpan Kategori' }), 303, categories);
    assert.equal(sql(`SELECT name FROM categories WHERE id_category = ${categoryId}`), `${categoryName} Baru`);
    pass([2], 'Edited the category; its original ID stayed the same.');

    await visit(admin, `${base}/create`);
    await capture(admin, 'product-create');
    const fields = { name: productName, id_category: String(categoryId), description: 'Produk khusus pengujian.',
        price: '299000.25', stock: '0', status: 'tersedia' };
    for (const [id, changes, field] of [
        [6, { id_category: '' }, 'id_category'],
        [7, { id_category: '2147483647' }, 'id_category'],
        [11, { stock: '-1' }, 'stock'],
        [12, { price: '-1' }, 'price'],
        [13, { status: 'draft' }, 'status'],
    ]) {
        await post(admin, `${base}/store`, { ...fields, ...changes });
        assert.ok(await admin.locator(`#catalog-${field}-error`).isVisible());
        assert.equal(sql(`SELECT COUNT(*) FROM products WHERE name = '${productName}'`), '0');
        pass([id], `Invalid ${field} rejected and no product was created.`);
    }
    for (const price of ['9999999999.999', '10000000000', '1e5']) {
        await post(admin, `${base}/store`, { ...fields, price });
        assert.ok(await admin.locator('#catalog-price-error').isVisible());
    }
    const files = await fixtures(admin);
    await post(admin, `${base}/store`, fields, [{ name: 'uji.txt', mimeType: 'text/plain', buffer: Buffer.from('bukan gambar') }]);
    assert.match(await admin.locator('#catalog-images-error').innerText(), /gambar JPG, PNG, atau WebP/);
    pass([18], 'Server rejected an unsupported upload.');
    await post(admin, `${base}/store`, fields, [{ ...files[1], buffer: Buffer.concat([files[1].buffer, Buffer.alloc(2 * 1024 * 1024)]) }]);
    assert.match(await admin.locator('#catalog-images-error').innerText(), /2 MB/);
    pass([19], 'Server rejected a PNG larger than 2 MB.');
    await post(admin, `${base}/store`, fields, Array(6).fill(files[0]));
    assert.match(await admin.locator('#catalog-images-error').innerText(), /Maksimal 5 gambar/);
    assert.equal(sql(`SELECT COUNT(*) FROM products WHERE name = '${productName}'`), '0');

    await visit(admin, `${base}/create`);
    for (const [name, value] of Object.entries(fields)) {
        const input = admin.locator(`#catalog-${name}`);
        if (['status', 'id_category'].includes(name)) await input.selectOption(value);
        else await input.fill(value);
    }
    await admin.locator('#catalog-images').setInputFiles(files);
    assert.equal(await admin.locator('#image-preview img').count(), 3);
    await capture(admin, 'image-preview');
    pass([20], 'Three browser previews decoded before submission.');
    await clickPost(admin, admin.getByRole('button', { name: 'Simpan Produk' }), 303, base);
    const id = Number(sql(`SELECT id_product FROM products WHERE name = '${productName}' AND stock = 0 AND price = 299000.25`));
    assert.ok(id > 0);
    pass([5, 10], 'Created a product with exact decimal price and zero stock.');
    const imageRows = sql(`SELECT id_image, image, is_primary FROM product_images WHERE id_product = ${id} ORDER BY id_image`)
        .split('\n').map((row) => row.split('\t'));
    assert.equal(imageRows.length, 3);
    assert.deepEqual(imageRows.map(([, image, primary]) => [image.split('.').pop(), primary]), [['jpg', '1'], ['png', '0'], ['webp', '0']]);
    for (const [, image] of imageRows) {
        assert.ok(existsSync(`public/uploads/products/${image}`));
        assert.equal((await guest.request.get(`${origin}/uploads/products/${image}`)).status(), 200);
    }
    pass([14, 15, 16, 17], 'JPG, PNG and WebP persisted in one request; all three files served, with the first primary.');

    await visit(guest, `/products?q=${suffix}`);
    assert.ok(await guest.getByRole('heading', { name: productName, exact: true }).isVisible());
    assert.match(await guest.locator('.product-card').innerText(), /Stok habis/i);
    await capture(guest, 'customer-catalog');
    await visit(guest, `/products/${id}`);
    assert.match(await guest.locator('main').innerText(), /Pembelian belum tersedia/);
    assert.equal(await guest.locator('[data-gallery-image]').count(), 3);
    await guest.locator('[data-gallery-image]').nth(2).click();
    assert.match(await guest.locator('#detail-image').getAttribute('src'), /\.webp$/);
    await capture(guest, 'customer-product-detail');
    pass([38], 'New product appeared in public search and detail, with gallery and no purchase action at stock zero.');

    await visit(admin, categories);
    admin.once('dialog', (dialog) => dialog.accept());
    await clickPost(admin, admin.getByRole('button', { name: `Hapus ${categoryName} Baru` }), 303, categories);
    assert.ok(await admin.getByRole('alert').getByText('Kategori masih memiliki produk.').isVisible());
    assert.equal(sql(`SELECT COUNT(*) FROM categories WHERE id_category = ${categoryId}`), '1');
    await capture(admin, 'category-delete-rejected');
    pass([4], 'Category deletion blocked while a product references it.');

    await visit(operator, `${base}/edit/${id}`);
    await capture(operator, 'product-edit');
    await operator.locator('section[aria-labelledby="gallery-title"]').screenshot({ path: `${screenshots}/image-gallery.png` });
    await clickPost(operator, operator.getByRole('button', { name: 'Jadikan Utama' }).last(), 303, `${base}/edit/${id}`);
    assert.equal(sql(`SELECT id_image FROM product_images WHERE id_product = ${id} AND is_primary = 1`), imageRows[2][0]);
    await capture(operator, 'primary-image');
    await visit(guest, `/products/${id}`);
    assert.match(await guest.locator('#detail-image').getAttribute('src'), /\.webp$/);
    pass([21], 'Operator changed the only primary image; storefront displayed the new one.');
    const retained = imageRows[0][1];
    for (const [index, pattern] of [[1, 'png'], [2, 'webp']]) {
        const form = operator.locator(`form[action$="/images/${imageRows[index][0]}/delete"]`);
        operator.once('dialog', (dialog) => dialog.accept());
        await clickPost(operator, form.getByRole('button'), 303, `${base}/edit/${id}`);
        assert.equal(sql(`SELECT COUNT(*) FROM product_images WHERE id_image = ${imageRows[index][0]}`), '0');
        assert.equal(existsSync(`public/uploads/products/${imageRows[index][1]}`), false, pattern);
    }
    pass([22], 'Operator deleted individual PNG and WebP records and their physical files.');
    assert.equal(sql(`SELECT image FROM product_images WHERE id_product = ${id} AND is_primary = 1`), retained);
    pass([23], 'Deleting the primary selected the remaining JPG.');

    await operator.locator('#catalog-description').fill('Deskripsi produk yang telah diperbarui.');
    await operator.locator('#catalog-status').selectOption('tidak_tersedia');
    await clickPost(operator, operator.getByRole('button', { name: 'Simpan Produk' }), 303, base);
    assert.equal(sql(`SELECT description FROM products WHERE id_product = ${id}`), 'Deskripsi produk yang telah diperbarui.');
    assert.equal(sql(`SELECT image FROM product_images WHERE id_product = ${id}`), retained);
    pass([8], 'Operator edited the product without removing its existing image.');
    await visit(guest, `/products?q=${suffix}`);
    assert.equal(await guest.locator('.product-card').count(), 0);
    await visit(guest, `/products/${id}`, 404);
    pass([39], 'Unavailable product was excluded from search and direct detail.');

    await visit(admin, base);
    await capture(admin, 'product-list');
    await admin.locator('#filter-q').fill('headphone');
    await admin.getByRole('button', { name: 'Terapkan' }).click();
    assert.equal(await admin.locator('tbody tr').count(), 2);
    assert.match(await admin.locator('.catalog-results').innerText(), /2 produk/);
    await capture(admin, 'product-search');
    pass([24], 'Server search returned the two matching headphone products.');
    await admin.locator('#filter-category').selectOption({ label: 'Elektronik' });
    await admin.getByRole('button', { name: 'Terapkan' }).click();
    assert.equal(await admin.locator('#filter-q').inputValue(), 'headphone');
    assert.equal(await admin.locator('tbody tr').count(), 2);
    await capture(admin, 'product-filter');
    await admin.locator('#filter-category').selectOption(String(categoryId));
    await admin.getByRole('button', { name: 'Terapkan' }).click();
    assert.equal(await admin.locator('tbody tr').count(), 0);
    pass([25], 'Category and search combined, preserving values and empty results.');

    await visit(admin, `${base}?status=tersedia`);
    const firstPage = await admin.locator('tbody th').allTextContents();
    await admin.getByRole('link', { name: 'Halaman 2' }).click();
    const current = new URL(admin.url());
    assert.equal(current.searchParams.get('status'), 'tersedia');
    assert.equal(current.searchParams.get('page'), '2');
    assert.match(await admin.locator('tbody tr').first().innerText(), /^9\s/);
    assert.ok((await admin.locator('tbody th').allTextContents()).every((name) => !firstPage.includes(name)));
    await capture(admin, 'product-pagination');
    pass([26], 'Second page showed different products, row numbering continued, and status persisted.');

    await visit(operator, `${inventory}?q=${suffix}`);
    const stockForm = operator.locator(`form[action$="/stock/${id}"]`);
    await stockForm.locator('input[name=stock]').fill('4');
    await clickPost(operator, stockForm.getByRole('button', { name: 'Simpan' }), 303, inventory);
    assert.equal(sql(`SELECT stock FROM products WHERE id_product = ${id}`), '4');
    await post(operator, `${base}/stock/${id}`, { stock: '-1', from: 'inventory' });
    assert.match(await operator.getByRole('alert').innerText(), /bilangan bulat/);
    assert.equal(sql(`SELECT stock FROM products WHERE id_product = ${id}`), '4');
    pass([27], 'Saved a stock-only update and rejected a negative stock-only update.');
    for (const [stock, condition, label, test] of [['low', 'BETWEEN 1 AND 5', 'Stok Rendah', 28], ['empty', '= 0', 'Stok Habis', 29]]) {
        await visit(operator, `${inventory}?stock=${stock}`);
        const count = sql(`SELECT COUNT(*) FROM products WHERE stock ${condition}`);
        assert.match(await operator.locator('.catalog-results').innerText(), new RegExp(`^${count} produk`));
        assert.ok((await operator.locator('tbody .stock').allTextContents()).every((text) => text.startsWith(label)));
        await capture(operator, `inventory-${stock === 'low' ? 'low-stock' : 'out-of-stock'}`);
        pass([test], `${label} filter matched database counts and row labels.`);
    }

    await visit(admin, `${base}?q=${suffix}`);
    admin.once('dialog', (dialog) => dialog.dismiss());
    await admin.getByRole('button', { name: `Hapus ${productName}` }).click();
    assert.equal(sql(`SELECT COUNT(*) FROM products WHERE id_product = ${id}`), '1');
    admin.once('dialog', (dialog) => dialog.accept());
    await clickPost(admin, admin.getByRole('button', { name: `Hapus ${productName}` }), 303, base);
    assert.equal(sql(`SELECT COUNT(*) FROM products WHERE id_product = ${id}`), '0');
    assert.equal(sql(`SELECT COUNT(*) FROM product_images WHERE id_product = ${id}`), '0');
    assert.equal(existsSync(`public/uploads/products/${retained}`), false);
    pass([9], 'Cancel preserved the product; confirmation removed it, its image row and its remaining upload.');
    await visit(admin, categories);
    admin.once('dialog', (dialog) => dialog.accept());
    await clickPost(admin, admin.getByRole('button', { name: `Hapus ${categoryName} Baru` }), 303, categories);
    assert.equal(sql(`SELECT COUNT(*) FROM categories WHERE id_category = ${categoryId}`), '0');
    pass([3], 'Deleted the now-unused dedicated category.');
}

async function designCases(admin, guest) {
    await visit(guest, '/');
    for (const selector of ['.hero', '#kategori .category-tile', '#produk-terbaru .product-card', '.spotlight', '.best-section', '.benefits', '.site-footer']) {
        assert.ok(await guest.locator(selector).first().isVisible(), selector);
    }
    await capture(guest, 'homepage');
    pass([42], 'Original homepage sections rendered and all images decoded.');
    for (const width of [320, 390, 768, 1024, 1360]) {
        await admin.setViewportSize({ width, height: 850 });
        for (const path of [base, `${base}/create`, categories, inventory]) {
            await visit(admin, path);
            assert.ok(await admin.evaluate(() => document.documentElement.scrollWidth <= innerWidth), `${path} at ${width}`);
        }
    }
    await admin.setViewportSize({ width: 390, height: 850 });
    await visit(admin, base);
    const region = admin.getByRole('region', { name: 'Daftar produk' });
    await region.focus();
    const before = await region.evaluate((element) => element.scrollLeft);
    await admin.keyboard.press('End');
    await admin.keyboard.press('ArrowRight');
    await admin.waitForFunction((left) => document.querySelector('.management-table').scrollLeft > left, before);
    await visit(admin, base);
    await capture(admin, 'product-management-mobile');
    pass([43], 'Four management pages fit at 320–1360 px; mobile table could scroll by keyboard.');

    if (previous) {
        assert.equal(execFileSync('git', ['status', '--short', '--untracked-files=all', '--', '../../week10', '../../week11'], { encoding: 'utf8' }).trim(), '');
        await guest.goto(previous + '/');
        assert.equal(await guest.locator('#produk-terbaru .product-card').count(), 12);
        await guest.goto(previous + '/login');
        await guest.locator('#auth-email').fill('admin@shopease.com');
        await guest.locator('#auth-password').fill(credentials['admin@shopease.com']);
        await guest.locator('main button[type=submit]').click();
        await guest.waitForURL(`${previous}/admin`);
        assert.ok(await guest.getByRole('heading', { name: 'Dashboard Admin' }).isVisible());
        pass([44], 'Git showed no Week 10/11 changes; Week 11 homepage and Admin login worked with the shared schema.');
    }
}

async function run() {
    mkdirSync(screenshots, { recursive: true });
    const browser = await chromium.launch({ channel: process.env.SHOPEASE_BROWSER || 'chrome' });
    try {
        const guest = await freshPage(browser);
        const { admin, operator } = await authCases(browser, guest);
        await catalogCases(admin, operator, guest);
        await designCases(admin, guest);
        assert.deepEqual(pageErrors, []);
    } finally {
        await browser.close();
        const uploadRows = sql(`SELECT image FROM product_images JOIN products USING (id_product) WHERE products.name = '${productName}'`);
        sql(`DELETE FROM products WHERE name = '${productName}';
            DELETE FROM categories WHERE name IN ('${categoryName}', '${categoryName} Baru')`);
        for (const image of uploadRows.split('\n')) {
            if (/^[a-f0-9]{32}\.(jpg|png|webp)$/.test(image)) {
                rmSync(`public/uploads/products/${image}`, { force: true });
            }
        }
        sql(`DELETE FROM users WHERE email = '${email}'`);
        console.log(`${passed.size}/44 Week 12 cases passed.`);
    }
}

run().catch((error) => {
    console.error(error);
    process.exitCode = 1;
});
