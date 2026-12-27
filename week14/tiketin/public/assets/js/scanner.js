import QrScanner from '../vendor/qr-scanner.min.js';

const form = document.querySelector('#validate-ticket');
const start = document.querySelector('#start-camera');
const stop = document.querySelector('#stop-camera');
const status = document.querySelector('#camera-status');
const video = document.querySelector('#qr-video');

const close = () => {
    scanner.stop();
    video.hidden = true;
    stop.hidden = true;
    start.disabled = false;
};

const scanner = new QrScanner(video, (result) => {
    close();
    status.textContent = 'QR terbaca. Memeriksa tiket…';
    form.elements.namedItem('token').value = result.data;
    form.requestSubmit();
}, { returnDetailedScanResult: true });

start.addEventListener('click', async () => {
    start.disabled = true;
    status.textContent = 'Meminta izin kamera…';
    try {
        video.hidden = false;
        await scanner.start();
        stop.hidden = false;
        status.textContent = 'Arahkan QR tiket ke kamera.';
    } catch {
        close();
        status.textContent = 'Kamera tidak tersedia. Masukkan kode tiket secara manual.';
    }
});

stop.addEventListener('click', () => {
    close();
    status.textContent = 'Kamera ditutup.';
    start.focus();
});

window.addEventListener('pagehide', () => scanner.stop());
