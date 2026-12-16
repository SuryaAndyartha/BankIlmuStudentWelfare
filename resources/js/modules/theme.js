// Mode malam "lampu meja": palet hangat gelap untuk membaca malam hari.
// Pilihan disimpan di localStorage (bi-theme) dan dipulihkan di <head> sebelum render.

import { play } from './sound.js';

const STORAGE_KEY = 'bi-theme';

const storage = {
    get(key) { try { return window.localStorage.getItem(key); } catch { return null; } },
    set(key, value) { try { window.localStorage.setItem(key, value); } catch { /* mode privat */ } },
};

export const isDark = () => document.documentElement.dataset.theme === 'dark';

function syncToggles() {
    const dark = isDark();
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.hidden = false;
        button.setAttribute('aria-pressed', String(dark));
        button.title = dark ? 'Matikan lampu meja (mode terang)' : 'Nyalakan lampu meja (mode malam)';
        button.classList.toggle('is-lit', dark);
        const icon = button.querySelector('.bi');
        icon?.classList.toggle('bi-lamp-fill', dark);
        icon?.classList.toggle('bi-lamp', !dark);
    });
}

export function initTheme() {
    if (storage.get(STORAGE_KEY) === 'dark') {
        document.documentElement.dataset.theme = 'dark';
    }
    syncToggles();

    document.addEventListener('click', (event) => {
        const toggle = event.target.closest('[data-theme-toggle]');
        if (!toggle) return;

        const nextDark = !isDark();
        if (nextDark) {
            document.documentElement.dataset.theme = 'dark';
            storage.set(STORAGE_KEY, 'dark');
        } else {
            delete document.documentElement.dataset.theme;
            storage.set(STORAGE_KEY, 'light');
        }
        syncToggles();
        play('kertas');
    });
}
