// Toggle menu navigasi pada layar mobile
document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-menu-toggle]');

    if (toggle) {
        document.querySelector('[data-menu]')?.classList.toggle('hidden');
    }
});

// Konfirmasi sebelum menghapus / aksi berbahaya
document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;

    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});
