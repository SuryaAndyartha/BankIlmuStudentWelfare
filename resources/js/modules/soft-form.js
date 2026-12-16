// Formulir yang kembali ke halaman yang sama (simpan, dukung, ulasan, laporan, moderasi)
// maupun yang dialihkan setelah berhasil (unggah materi, ajukan permintaan) dikirim lewat
// fetch agar suara langsung terdengar tanpa jeda muat ulang.
//
//   <form data-soft-form data-sound="pensil">            bunyi setelah server menjawab
//   <form data-soft-form data-sound-instant="bookmark">   bunyi seketika saat diklik
//   <div data-soft-region="nama">  bagian halaman yang diganti dengan versi baru dari server
//
// Bila gagal terhubung ke server, formulir dikirim ulang dengan cara biasa sehingga
// tetap berfungsi tanpa JavaScript.

import { isEnabled, play } from './sound.js';

const FLASH_KEY = 'bi-flash-next';

function syncSourceSwitches() {
    document.querySelectorAll('[data-source-switch]').forEach((root) => {
        const value = root.querySelector('input[name="source"]:checked')?.value ?? 'file';
        root.querySelectorAll('[data-source-panel]').forEach((panel) => {
            panel.hidden = panel.dataset.sourcePanel !== value;
        });
    });
}

function restorePendingFlash() {
    let saved = null;
    try {
        saved = JSON.parse(window.sessionStorage.getItem(FLASH_KEY) ?? 'null');
        window.sessionStorage.removeItem(FLASH_KEY);
    } catch { /* abaikan */ }
    if (!saved || Date.now() - saved.at > 15000 || !saved.html) return;

    const region = document.querySelector('[data-soft-region="flash"]');
    if (!region || region.querySelector('.alert')) return;
    region.innerHTML = saved.html;
    showAsToast(region);
}

export function initSoftForms() {
    restorePendingFlash();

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

        let response;
        try {
            response = await fetch(form.action, {
                method: (form.getAttribute('method') || 'POST').toUpperCase(),
                body,
                headers: { Accept: 'text/html' },
                credentials: 'same-origin',
            });
            if (!response.ok) throw new Error('fallback');

            const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
            const hasSuccess = Boolean(doc.querySelector('.alert-success'));

            // Redirect ke halaman lain (mis. unggah materi → Materi saya / Detail materi):
            // bunyikan suara sekarang selagi AudioContext masih aktif, simpan pesan flash, lalu pindah.
            if (new URL(response.url).pathname !== location.pathname) {
                const soundName = hasSuccess ? (!instant ? form.dataset.sound : null) : 'gagal';
                if (soundName) play(soundName);

                const flashHtml = doc.querySelector('[data-soft-region="flash"]')?.innerHTML?.trim();
                if (flashHtml) {
                    try {
                        window.sessionStorage.setItem(FLASH_KEY, JSON.stringify({ html: flashHtml, at: Date.now() }));
                    } catch { /* abaikan */ }
                }

                const waitMs = soundName && isEnabled() ? 380 : 0;
                setTimeout(() => window.location.assign(response.url), waitMs);
                return;
            }

            document.querySelectorAll('[data-soft-region]').forEach((region) => {
                const next = doc.querySelector(`[data-soft-region="${region.dataset.softRegion}"]`);
                if (!next) return;
                const node = document.importNode(next, true);
                region.replaceWith(node);
                if (node.dataset.softRegion === 'flash') showAsToast(node);
            });
            syncSourceSwitches();

            // Setiap aksi yang berhasil membawa pesan status; tanpa itu berarti isian ditolak.
            if (!hasSuccess) play('gagal');
            else if (!instant && form.dataset.sound) play(form.dataset.sound);
        } catch {
            if (!response) HTMLFormElement.prototype.submit.call(form);
            else window.location.assign(response.url || location.href);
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
