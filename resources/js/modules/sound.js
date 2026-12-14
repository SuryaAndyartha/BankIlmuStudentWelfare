// Suara interaksi yang pelan dan pendek. Berkas ada di public/sound/*.mp3
// (sudah disetarakan ke kisaran -25 s.d. -29 LUFS, < 1,1 detik).
//
// Pemakaian:
//   <form data-sound="pensil">  bunyi setelah halaman kembali dengan pesan berhasil;
//                               bila isian ditolak (error validasi) bunyi "gagal".
//   <button data-sound-click="kertas">  bunyi langsung saat diklik.
//   play('buka-buku') dari modul lain.
// Pengguna bisa mematikan lewat tombol [data-sound-toggle]; pilihan disimpan di browser.

const STORAGE_KEY = 'bi-sound';
const PENDING_KEY = 'bi-sound-next';
const BASE_URL = '/sound/';

// Volume keseluruhan dan penyesuaian per suara (0..1). Ubah di sini bila masih terlalu keras/pelan.
const MASTER = 0.55;
const LEVELS = {
    'buka-buku': 0.9,
    kertas: 0.85,
    bookmark: 1,
    pensil: 1,
    berhasil: 1,
    gagal: 0.7,
};

let context = null;
const buffers = new Map();
const lastPlayed = new Map();

const storage = {
    get(key) { try { return window.localStorage.getItem(key); } catch { return null; } },
    set(key, value) { try { window.localStorage.setItem(key, value); } catch { /* mode privat */ } },
};

export const isEnabled = () => storage.get(STORAGE_KEY) !== 'off';

function audioContext() {
    if (!context) {
        const Ctx = window.AudioContext || window.webkitAudioContext;
        if (!Ctx) return null;
        context = new Ctx();
    }
    return context;
}

function load(name) {
    if (!buffers.has(name)) {
        const ctx = audioContext();
        // Suara untuk halaman hasil formulir sudah mulai diunduh di <head> (partials/head-extras).
        const early = window.__biSoundPrefetch?.[name];
        buffers.set(name, ctx
            ? (early ?? fetch(`${BASE_URL}${name}.mp3`).then((r) => (r.ok ? r.arrayBuffer() : null)))
                .then((data) => (data ? data : Promise.reject(new Error('missing'))))
                .then((data) => ctx.decodeAudioData(data))
                .catch(() => null) // berkas belum ada: diam saja
            : Promise.resolve(null));
    }
    return buffers.get(name);
}

async function ready(ctx) {
    if (ctx.state === 'running') return true;
    // Browser bisa menahan audio tanpa interaksi pengguna; jangan menunggu selamanya.
    await Promise.race([ctx.resume().catch(() => {}), new Promise((r) => setTimeout(r, 300))]);
    return ctx.state === 'running';
}

export async function play(name) {
    if (!isEnabled() || !(name in LEVELS)) return;

    const now = performance.now();
    if (now - (lastPlayed.get(name) ?? -Infinity) < 150) return; // klik beruntun tidak menumpuk
    lastPlayed.set(name, now);

    const ctx = audioContext();
    if (!ctx || !(await ready(ctx))) return;
    const buffer = await load(name);
    if (!buffer) return;

    const source = ctx.createBufferSource();
    const gain = ctx.createGain();
    source.buffer = buffer;
    gain.gain.value = MASTER * LEVELS[name];
    source.connect(gain).connect(ctx.destination);
    source.start();
}

function syncToggles() {
    const on = isEnabled();
    document.querySelectorAll('[data-sound-toggle]').forEach((button) => {
        button.hidden = false;
        button.setAttribute('aria-pressed', String(on));
        button.title = on ? 'Matikan suara' : 'Nyalakan suara';
        const icon = button.querySelector('.bi');
        icon?.classList.toggle('bi-volume-up', on);
        icon?.classList.toggle('bi-volume-mute', !on);
    });
}

function playPendingFromLastForm() {
    let pending = null;
    try {
        pending = JSON.parse(window.sessionStorage.getItem(PENDING_KEY) ?? 'null');
        window.sessionStorage.removeItem(PENDING_KEY);
    } catch { /* abaikan */ }
    if (!pending || Date.now() - pending.at > 30000) return;

    if (document.querySelector('.alert-success')) play(pending.name);
    else if (document.querySelector('.is-invalid, .invalid-feedback, .alert-danger, .text-danger')) play('gagal');
}

export function initSound() {
    syncToggles();

    document.addEventListener('click', (event) => {
        const toggle = event.target.closest('[data-sound-toggle]');
        if (toggle) {
            storage.set(STORAGE_KEY, isEnabled() ? 'off' : 'on');
            syncToggles();
            play('kertas');
            return;
        }
        const trigger = event.target.closest('[data-sound-click]');
        if (trigger) play(trigger.dataset.soundClick);
    });

    document.addEventListener('submit', (event) => {
        const form = event.target.closest('form[data-sound]');
        // Formulir data-soft-form tidak memuat ulang halaman; suaranya diurus soft-form.js.
        if (!form || event.defaultPrevented || form.hasAttribute('data-soft-form')) return;
        try {
            window.sessionStorage.setItem(PENDING_KEY, JSON.stringify({ name: form.dataset.sound, at: Date.now() }));
        } catch { /* abaikan */ }
    });

    // Siapkan semua suara setelah interaksi pertama supaya bunyi berikutnya tanpa jeda.
    document.addEventListener('pointerdown', () => {
        if (!isEnabled()) return;
        const ctx = audioContext();
        ctx?.resume().catch(() => {});
        Object.keys(LEVELS).forEach(load);
    }, { once: true, passive: true });

    playPendingFromLastForm();
}
