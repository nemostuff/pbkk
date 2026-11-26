const assert = require('node:assert/strict');
const { execFileSync } = require('node:child_process');
const { mkdirSync } = require('node:fs');
const { chromium } = require('playwright-core');

const origin = process.env.SHOPEASE_URL || 'http://localhost:8082';
const screenshots = process.env.SHOPEASE_SMOKE_SCREENSHOTS || 'writable/.local/storefront-smoke';

async function run() {
    const browser = await chromium.launch({ channel: 'chrome' });
    try {
        const page = await browser.newPage({ viewport: { width: 1440, height: 1000 } });
        const errors = [];
        const expectedErrors = new Set();
        page.on('pageerror', (error) => errors.push(error.message));
        page.on('console', (message) => {
            if (message.type() === 'error') errors.push(message.text());
        });
        page.on('requestfailed', (request) => {
            const reason = request.failure().errorText;
            if (reason !== 'net::ERR_ABORTED') errors.push(`${reason}: ${request.url()}`);
        });
        page.on('response', (response) => {
            const key = `${response.request().method()} ${response.url()} ${response.status()}`;
            if (response.status() >= 400 && !expectedErrors.has(key)) errors.push(key);
        });

        async function visit(path, status = 200) {
            const response = await page.goto(origin + path, { waitUntil: 'networkidle' });
            assert.equal(response.status(), status, path);
        }

        async function checkLayout() {
            const problems = await page.evaluate(async () => {
                const images = [...document.images];
                images.forEach((image) => { image.loading = 'eager'; });
                const decoded = await Promise.allSettled(images.map((image) => image.decode()));
                const broken = decoded.flatMap((result, i) => result.status === 'rejected' ? [images[i].src] : []);
                if (document.documentElement.scrollWidth > window.innerWidth) broken.push('horizontal overflow');
                return broken;
            });
            assert.deepEqual(problems, [], page.url());
        }

        async function capture(filename) {
            await checkLayout();
            await page.screenshot({ path: `${screenshots}/${filename}.png`, fullPage: true });
        }

        mkdirSync(screenshots, { recursive: true });
        await visit('/');
        assert.equal(await page.locator('#produk-terbaru .product-card').count(), 12);
        assert.match(await page.locator('.best-section').innerText(), /Belum ada data penjualan/);
        await capture('homepage-desktop');
        const nav = page.getByRole('navigation', { name: 'Navigasi utama' });
        await page.getByRole('link', { name: 'Lihat promo pilihan' }).click();
        assert.match(page.url(), /#promo$/);
        await nav.getByRole('link', { name: 'Kategori' }).click();
        assert.match(page.url(), /#kategori$/);
        await page.getByRole('link', { name: 'Belanja Sekarang' }).click();
        assert.match(page.url(), /#produk-terbaru$/);
        await page.getByRole('link', { name: 'Lihat Koleksi Elektronik' }).click();
        await page.waitForURL('**/categories/elektronik');
        await nav.getByRole('link', { name: 'Beranda' }).click();
        await page.locator('.hero-caption a').click();
        await page.waitForURL('**/products/1');
        await nav.getByRole('link', { name: 'Beranda' }).click();
        await page.locator('.hero').getByRole('link', { name: 'Lihat Katalog' }).click();
        await page.waitForURL('**/products');
        assert.equal(await page.locator('.product-card').count(), 12);
        await capture('catalog');

        await page.fill('#catalog-query', 'wireless headphone');
        await page.getByRole('button', { name: 'Terapkan' }).click();
        await page.getByRole('link', { name: 'Detail Wireless Headphone' }).click();
        await page.waitForURL('**/products/1');
        assert.match(await page.locator('main').innerText(), /Rp299\.000[\s\S]*Stok tersedia: 20/);
        await capture('product-detail');
        await page.getByRole('link', { name: 'Kembali ke katalog' }).click();
        await page.waitForURL('**/products');
        await page.selectOption('#catalog-category', 'elektronik');
        await page.selectOption('#catalog-sort', 'price-desc');
        await page.getByRole('button', { name: 'Terapkan' }).click();
        assert.deepEqual(await page.locator('.product-card .price').allTextContents(), ['Rp450.000', 'Rp429.000', 'Rp350.000', 'Rp299.000']);
        await page.selectOption('#catalog-sort', 'price-asc');
        await page.getByRole('button', { name: 'Terapkan' }).click();
        assert.deepEqual(await page.locator('.product-card .price').allTextContents(), ['Rp299.000', 'Rp350.000', 'Rp429.000', 'Rp450.000']);
        await page.getByRole('link', { name: 'Reset filter' }).click();
        await page.fill('#nav-q', 'sNeAkErS');
        await page.getByRole('button', { name: 'Cari produk', exact: true }).click();
        assert.deepEqual(await page.locator('.product-card h3').allTextContents(), ['Sepatu Sneakers', 'Sneakers Casual']);
        await page.fill('#catalog-query', 'produk-tidak-ada');
        await page.getByRole('button', { name: 'Terapkan' }).click();
        await page.getByRole('heading', { name: 'Produk tidak ditemukan' }).waitFor();
        await page.getByRole('link', { name: 'Lihat Semua Produk' }).click();
        assert.equal(await page.locator('.product-card').count(), 12);
        console.log('PASS catalog: CTA, detail/back, search, category and bidirectional price sort, reset, empty results.');

        await nav.getByRole('link', { name: 'Tentang Kami' }).click();
        await capture('about');
        await page.getByRole('link', { name: 'Jelajahi Katalog' }).click();
        await page.waitForURL('**/products');
        await nav.getByRole('link', { name: 'Kontak' }).click();
        await capture('contact');
        await page.getByRole('button', { name: 'Periksa Isian' }).click();
        assert.equal(await page.locator('#contact-name').evaluate((field) => field.validity.valueMissing), true);
        await page.fill('#contact-name', 'Contoh');
        await page.fill('#contact-email', 'salah');
        await page.fill('#contact-subject', 'Produk demo');
        await page.fill('#contact-message', 'Ini hanya sebuah pesan contoh.');
        await page.getByRole('button', { name: 'Periksa Isian' }).click();
        assert.equal(await page.locator('#contact-email').evaluate((field) => field.validity.typeMismatch), true);
        await page.fill('#contact-email', 'contoh@example.com');
        await page.fill('#contact-message', '           ');
        expectedErrors.add(`POST ${origin}/contact 422`);
        const invalid = page.waitForResponse((response) => response.request().method() === 'POST');
        await page.getByRole('button', { name: 'Periksa Isian' }).click();
        assert.equal((await invalid).status(), 422);
        assert.equal(await page.locator('#error-message').innerText(), 'Masukkan pesan.');
        await page.fill('#contact-message', 'Ini hanya sebuah pesan contoh.');
        await page.getByRole('button', { name: 'Periksa Isian' }).click();
        await page.getByRole('status').getByText(/Tidak ada pesan yang dikirim/).waitFor();
        console.log('PASS contact: required fields, email format, server-side rejection (422), valid demo check.');

        for (const [name, path] of [['Masuk', '/login'], ['Daftar', '/register']]) {
            await page.locator('.account-actions').getByRole('link', { name, exact: true }).click();
            await page.waitForURL(`${origin}${path}`);
        }

        const cart = page.getByRole('button', { name: 'Keranjang (belum tersedia)' });
        const dialog = page.getByRole('dialog');
        await cart.click();
        await dialog.getByRole('button', { name: 'Tutup' }).click();
        assert.equal(await dialog.isVisible(), false);
        await cart.click();
        await page.keyboard.press('Escape');
        assert.equal(await dialog.isVisible(), false);
        await cart.click();
        await dialog.getByRole('link', { name: 'Lihat Katalog' }).click();
        await page.waitForURL('**/products');

        await visit('/');
        const destinations = await page.locator('.category-tile').evaluateAll((links) => links.map((a) => a.pathname));
        for (const path of destinations) {
            await visit('/');
            await page.locator(`.category-tile[href$="${path}"]`).click();
            await page.waitForURL(`**${path}`);
            assert.ok(await page.locator('.product-card').count() > 0);
            assert.equal(await page.locator('#catalog-category').inputValue(), path.split('/').at(-1));
        }

        for (const [id, name, price, stock] of [
            [1, 'Wireless Headphone', 'Rp299.000', 20],
            [2, 'Sneakers Casual', 'Rp350.000', 15],
            [3, 'Smart Watch', 'Rp450.000', 10],
        ]) {
            await visit(`/products/${id}`);
            assert.equal(await page.locator('h1').innerText(), name);
            assert.equal(await page.locator('.detail-copy .price').innerText(), price);
            assert.equal(await page.locator('.detail-copy .stock').innerText(), `Stok tersedia: ${stock}`);
        }
        await visit('/products/10');
        assert.equal(await page.locator('.detail-copy .stock').innerText(), 'Stok habis');
        console.log('PASS navigation: About, Contact, promo links, all six categories and availability dialogs. HOL prices and stock verified.');

        for (const width of [375, 768, 1024, 1440]) {
            await page.setViewportSize({ width, height: width === 375 ? 812 : 1000 });
            for (const path of ['/', '/products', '/products/1', '/about', '/contact']) {
                await visit(path);
                await checkLayout();
                if (width === 375 && path === '/') await capture('homepage-mobile');
            }
        }
        await page.setViewportSize({ width: 375, height: 812 });
        await visit('/');
        await page.keyboard.press('Tab');
        assert.equal(await page.evaluate(() => document.activeElement.textContent.trim()), 'Lewati ke konten');
        const toggle = page.getByRole('button', { name: 'Menu' });
        await toggle.focus();
        await page.keyboard.press('Enter');
        assert.equal(await toggle.getAttribute('aria-expanded'), 'true');
        await page.keyboard.press('Escape');
        assert.equal(await toggle.getAttribute('aria-expanded'), 'false');
        await toggle.click();
        await nav.getByRole('link', { name: 'Kategori' }).click();
        assert.match(page.url(), /#kategori$/);
        assert.equal(await nav.isVisible(), false);
        console.log('PASS responsive: five pages at 375, 768, 1024 and 1440 px; no overflow or broken images. Mobile menu works by keyboard and click.');

        const serverValidationMessage = /^Failed to load resource: the server responded with a status of 422\b/;
        assert.deepEqual(errors.filter((error) => !serverValidationMessage.test(error)), [], 'unexpected browser errors on valid pages');
        await visit('/');
        const links = await page.locator('a[href]').evaluateAll((anchors) => [...new Set(anchors.map((anchor) => anchor.href))]);
        for (const link of links) {
            const url = new URL(link);
            assert.equal(url.origin, new URL(origin).origin);
            const response = await page.request.get(url.href);
            assert.equal(response.status(), 200, url.href);
            if (url.hash) {
                assert.ok((await response.text()).includes(`id="${url.hash.slice(1)}"`), url.href);
            }
        }
        console.log('PASS links: all homepage destinations return 200 and all section targets exist.');

        errors.length = 0;
        for (const path of ['/products/999', '/products/13', '/products/abc', '/categories/invalid']) {
            expectedErrors.add(`GET ${origin}${path} 404`);
            await visit(path, 404);
            await page.getByRole('link', { name: 'Kembali ke Katalog' }).waitFor();
            await checkLayout();
        }
        const notFoundMessage = /^Failed to load resource: the server responded with a status of 404\b/;
        assert.deepEqual(errors.filter((error) => !notFoundMessage.test(error)), [], 'unexpected browser errors on 404 pages');
        console.log('PASS expected 404s for missing, inactive and malformed products and invalid category.');

        const routeText = execFileSync('php', ['spark', 'routes', '--no-color'], { encoding: 'utf8' });
        await page.setViewportSize({ width: 1440, height: 650 });
        await page.setContent('<meta charset="UTF-8"><title>php spark routes</title><body style="margin:36px;background:#10152a;color:#f8fafc"><h1 style="font:600 22px monospace">php spark routes</h1><pre style="font:14px/1.6 monospace"></pre></body>');
        await page.locator('pre').evaluate((element, text) => { element.textContent = text.trim(); }, routeText);
        await page.screenshot({ path: `${screenshots}/routes.png` });
    } finally {
        await browser.close();
    }
}

run().catch((error) => {
    console.error(error);
    process.exitCode = 1;
});
