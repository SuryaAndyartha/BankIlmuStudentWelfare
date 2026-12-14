import * as bootstrap from 'bootstrap';
import { initSound } from './modules/sound.js';
import { initSoftForms } from './modules/soft-form.js';

window.bootstrap = bootstrap;

// Tooltip Bootstrap untuk elemen dengan data-bs-toggle="tooltip".
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));

// Konfirmasi untuk aksi yang tidak bisa dibatalkan: <form data-confirm="Pesan">.
document.addEventListener('submit', (event) => {
    const form = event.target.closest('form[data-confirm]');
    if (form && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});

// Formulir unggah: tampilkan isian berkas atau link sesuai pilihan sumber.
document.querySelectorAll('[data-source-switch]').forEach((root) => {
    const sync = () => {
        const value = root.querySelector('input[name="source"]:checked')?.value ?? 'file';
        root.querySelectorAll('[data-source-panel]').forEach((panel) => {
            panel.hidden = panel.dataset.sourcePanel !== value;
        });
    };
    root.addEventListener('change', sync);
    sync();
});

// Pilihan bintang rating: perbarui label teks saat dipilih (didelegasikan, karena
// bagian ulasan bisa diganti tanpa muat ulang oleh soft-form.js).
document.addEventListener('change', (e) => {
    const group = e.target.closest('[data-rating-input]');
    const label = group?.querySelector('[data-rating-label]');
    const words = ['', 'Kurang', 'Cukup', 'Baik', 'Sangat baik', 'Luar biasa'];
    if (label && e.target.name === 'rating') label.textContent = words[e.target.value] ?? '';
});

initSound();
initSoftForms();

// Modul berat dimuat hanya bila dibutuhkan halaman.
if (document.querySelector('[data-chart]')) {
    import('./modules/charts.js').then((m) => m.initCharts());
}
if (document.querySelector('[data-catalog]')) {
    import('./modules/catalog-nav.js').then((m) => m.initCatalogNav());
}
if (document.querySelector('[data-pdf-viewer]')) {
    import('./modules/pdf-viewer.js').then((m) => m.initPdfViewers());
}
