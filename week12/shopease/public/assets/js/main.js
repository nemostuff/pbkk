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

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

const imageInput = document.querySelector('[data-image-preview]');
if (imageInput) {
    const preview = document.getElementById('image-preview');
    const accepted = ['image/jpeg', 'image/png', 'image/webp'];
    let urls = [];
    const clearPreview = () => {
        urls.forEach((url) => URL.revokeObjectURL(url));
        urls = [];
        preview.replaceChildren();
    };
    const renderPreview = () => {
        clearPreview();
        const files = Array.from(imageInput.files);
        const limit = Number(imageInput.dataset.imagePreview);
        const warning = files.length > limit
            ? `Pilih maksimal ${limit} gambar.`
            : files.some((file) => file.size > 2 * 1024 * 1024)
                ? 'Batas ukuran setiap gambar adalah 2 MB.'
                : '';
        imageInput.setCustomValidity(warning);
        if (warning) {
            const message = document.createElement('p');
            message.className = 'notice form-error';
            message.textContent = warning;
            preview.append(message);
        }
        files.slice(0, limit).forEach((file) => {
            const figure = document.createElement('figure');
            figure.className = 'management-image';
            if (accepted.includes(file.type) && file.size <= 2 * 1024 * 1024) {
                const image = document.createElement('img');
                const url = URL.createObjectURL(file);
                urls.push(url);
                image.src = url;
                image.alt = '';
                figure.append(image);
            }
            const label = document.createElement('figcaption');
            label.textContent = file.name;
            figure.append(label);
            preview.append(figure);
        });
    };
    imageInput.addEventListener('change', renderPreview);
    window.addEventListener('pagehide', clearPreview);
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) renderPreview();
    });
}

const detailImage = document.getElementById('detail-image');
const gallery = document.querySelectorAll('[data-gallery-image]');
gallery.forEach((link) => {
    link.addEventListener('click', (event) => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        detailImage.src = link.href;
        detailImage.alt = link.dataset.imageAlt;
        gallery.forEach((item) => item.setAttribute('aria-current', String(item === link)));
    });
});
