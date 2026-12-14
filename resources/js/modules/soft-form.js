// Formulir kecil yang kembali ke halaman yang sama (simpan, dukung, ulasan, laporan)
// dikirim lewat fetch tanpa muat ulang: suaranya langsung terdengar dan posisi gulir tetap.
//
//   <form data-soft-form data-sound="pensil">            bunyi setelah server menjawab
//   <form data-soft-form data-sound-instant="bookmark">   bunyi seketika saat diklik
//   <div data-soft-region="nama">  bagian halaman yang diganti dengan versi baru dari server
//
// Bila jawabannya tidak biasa (gagal, dialihkan ke halaman lain), formulir dikirim ulang
// dengan cara biasa sehingga tetap berfungsi tanpa JavaScript.

import { play } from './sound.js';

export function initSoftForms() {
    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-soft-form]');
        if (!form || event.defaultPrevented || form.getAttribute('aria-busy') === 'true') return;
        event.preventDefault();

        const instant = form.dataset.soundInstant;
        if (instant) play(instant);

        const submitter = event.submitter ?? null;
        let body;
        try { body = new FormData(form, submitter); } catch { body = new FormData(form); }

        form.setAttribute('aria-busy', 'true');
        submitter?.setAttribute('disabled', '');

        try {
            const response = await fetch(form.action, {
                method: (form.getAttribute('method') || 'POST').toUpperCase(),
                body,
                headers: { Accept: 'text/html' },
                credentials: 'same-origin',
            });
            if (!response.ok || new URL(response.url).pathname !== location.pathname) throw new Error('fallback');

            const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
            document.querySelectorAll('[data-soft-region]').forEach((region) => {
                const next = doc.querySelector(`[data-soft-region="${region.dataset.softRegion}"]`);
                if (!next) return;
                const node = document.importNode(next, true);
                region.replaceWith(node);
                if (node.dataset.softRegion === 'flash') showAsToast(node);
            });

            // Setiap aksi yang berhasil membawa pesan status; tanpa itu berarti isian ditolak.
            if (!doc.querySelector('.alert-success')) play('gagal');
            else if (!instant && form.dataset.sound) play(form.dataset.sound);
        } catch {
            HTMLFormElement.prototype.submit.call(form);
        } finally {
            form.removeAttribute('aria-busy');
            submitter?.removeAttribute('disabled');
        }
    });
}

// Pesan berhasil dari formulir tanpa muat ulang tampil melayang di pojok, supaya
// halaman tidak terdorong ke bawah, lalu hilang sendiri.
let toastTimer = null;
function showAsToast(region) {
    clearTimeout(toastTimer);
    if (!region.querySelector('.alert')) return;
    region.classList.add('flash-toast');
    toastTimer = setTimeout(() => {
        region.classList.add('is-leaving');
        region.addEventListener('animationend', () => region.replaceChildren(), { once: true });
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) region.replaceChildren();
    }, 4500);
}
