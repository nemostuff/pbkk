const toggle = document.querySelector('.menu-toggle');
const menu = document.querySelector('#store-menu');
const desktop = window.matchMedia('(min-width: 70rem)');
const dialog = document.querySelector('#availability');
const dialogTitle = document.querySelector('#availability-title');
const accountMenu = document.querySelector('.account-menu');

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
    if (event.key === 'Escape' && accountMenu?.open && !dialog.open) {
        accountMenu.open = false;
        accountMenu.querySelector('summary').focus();
        return;
    }
    if (event.key === 'Escape' && !desktop.matches && !menu.hidden && !dialog.open) {
        setMenu(false);
        toggle.focus();
    }
});

document.addEventListener('click', (event) => {
    if (accountMenu?.open && !accountMenu.contains(event.target)) {
        accountMenu.open = false;
    }
});

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = document.getElementById(button.getAttribute('aria-controls'));
    const setVisibility = (visible) => {
        input.type = visible ? 'text' : 'password';
        const action = visible ? 'Sembunyikan' : 'Tampilkan';
        button.textContent = action;
        button.setAttribute('aria-label', `${action} ${button.dataset.fieldLabel.toLowerCase()}`);
    };

    setVisibility(false);
    button.hidden = false;
    button.addEventListener('click', () => setVisibility(input.type === 'password'));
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
