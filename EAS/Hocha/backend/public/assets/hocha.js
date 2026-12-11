'use strict';

document.addEventListener('DOMContentLoaded', () => {
  const scrollTop = document.querySelector('[data-scroll-top]');
  if (scrollTop) {
    const updateScrollTop = () => { scrollTop.hidden = window.scrollY < 360; };
    window.addEventListener('scroll', updateScrollTop, { passive: true });
    window.addEventListener('pageshow', updateScrollTop);
    scrollTop.addEventListener('click', (event) => {
      event.preventDefault();
      document.getElementById('atas').focus({ preventScroll: true });
      const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
    });
    updateScrollTop();
  }

  for (const form of document.querySelectorAll('[data-confirm]')) {
    form.addEventListener('submit', (event) => {
      if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
  }
  document.querySelector('[data-print]')?.addEventListener('click', () => window.print());

  const checkout = document.querySelector('[data-checkout]');
  if (checkout) {
    const method = checkout.elements.fulfillment;
    const address = checkout.querySelector('[data-address]');
    const total = checkout.querySelector('[data-checkout-total]');
    const rupiah = new Intl.NumberFormat('id-ID');
    function updateCheckout() {
      const delivery = method.value === 'delivery';
      address.hidden = !delivery;
      checkout.elements.address.required = delivery;
      total.textContent = 'Rp' + rupiah.format(Number(checkout.dataset.subtotal) + (delivery ? Number(checkout.dataset.deliveryFee) : 0));
    }
    for (const option of method) option.addEventListener('change', updateCheckout);
    updateCheckout();
  }

  const payment = document.querySelector('[data-payment]');
  const qrFrame = document.querySelector('[data-qr]');
  if (payment && qrFrame && typeof window.qrcode === 'function') {
    const qr = window.qrcode(0, 'M');
    const status = document.querySelector('[data-payment-status]');
    qr.addData(qrFrame.dataset.qr);
    qr.make();
    qrFrame.innerHTML = qr.createSvgTag(6, 24);
    const qrImage = qrFrame.querySelector('svg');
    qrImage.setAttribute('role', 'img');
    qrImage.setAttribute('aria-label', 'Kode QR Hōcha');
    status.textContent = 'Pembayaran dikonfirmasi otomatis dalam 5 detik.';
    const timer = window.setTimeout(() => {
      status.textContent = 'Sedang mengonfirmasi pembayaran…';
      payment.requestSubmit();
    }, 5000);
    payment.addEventListener('submit', () => window.clearTimeout(timer), { once: true });
  }
});
