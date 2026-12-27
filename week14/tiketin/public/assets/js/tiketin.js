document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

document.querySelectorAll('[data-checkout] input[data-ticket]').forEach((quantity) => {
    const participants = document.querySelector(`[data-attendees="${quantity.dataset.ticket}"]`);
    const template = document.querySelector('#attendee-template');
    const sync = () => {
        const count = Math.min(Number(quantity.max), Math.max(0, Math.trunc(Number(quantity.value) || 0)));
        Array.from(participants.children).forEach((row, index) => {
            row.hidden = index >= count;
            row.disabled = index >= count;
        });
        for (let index = participants.children.length; index < count; index++) {
            const block = template.content.cloneNode(true);
            block.querySelector('legend').textContent = `Peserta ${index + 1}`;
            const [name, email] = block.querySelectorAll('input');
            const prefix = `attendees[${quantity.dataset.ticket}][${index}]`;
            name.name = `${prefix}[name]`;
            email.name = `${prefix}[email]`;
            participants.append(block);
        }
    };
    quantity.addEventListener('input', sync);
    sync();
});

if (window.DataTable) {
    document.querySelectorAll('[data-datatable]').forEach((table) => {
        new window.DataTable(table, {
            order: [],
            language: {
                search: 'Cari dalam tabel:',
                lengthMenu: '_MENU_ baris per halaman',
                info: 'Baris _START_–_END_ dari _TOTAL_',
                infoEmpty: 'Tidak ada baris',
                infoFiltered: '(dari _MAX_ baris)',
                zeroRecords: 'Tidak ada baris yang cocok',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Lanjut', previous: 'Kembali' },
            },
        });
    });
}
