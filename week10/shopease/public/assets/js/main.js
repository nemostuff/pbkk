const toggle = document.querySelector('.menu-toggle');
const menu = document.querySelector('#store-menu');
const desktop = window.matchMedia('(min-width: 70rem)');
const dialog = document.querySelector('#availability');
const dialogTitle = document.querySelector('#availability-title');

function setMenu(open) {
    menu.hidden = !open;
    toggle.setAttribute('aria-expanded', String(open));
}

function syncMenu() {
    toggle.hidden = desktop.matches;
    setMenu(desktop.matches);
}

syncMenu();
desktop.addEventListener('change', syncMenu);
toggle.addEventListener('click', () => setMenu(menu.hidden));

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !desktop.matches && !menu.hidden && !dialog.open) {
        setMenu(false);
        toggle.focus();
    }
});

menu.querySelector('a[href$="#kategori"]').addEventListener('click', () => {
    const categories = document.querySelector('#kategori');
    if (!desktop.matches && categories) {
        setMenu(false);
        categories.focus({ preventScroll: true });
    }
});

document.querySelectorAll('[data-unavailable]').forEach((button) => {
    button.hidden = false;
    button.addEventListener('click', () => {
        dialogTitle.textContent = button.dataset.unavailable;
        dialog.showModal();
    });
});
