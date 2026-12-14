// Navigasi di dalam katalog tanpa memuat ulang halaman.
//
// Klik buku di rak, pilihan prodi, pencarian, filter, urutan, dan halaman hasil
// diambil lewat fetch lalu ditukar di tempat: posisi gulir tidak melompat,
// tinggi buku beranimasi ke nilai barunya, dan hasil muncul dengan pudar pelan.
// Bila ada yang tidak biasa (gagal, dialihkan ke login, dsb.) browser kembali
// memuat halaman seperti biasa, jadi tanpa JavaScript katalog tetap berfungsi.

import { play } from './sound.js';

const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
let controller = null;

export function initCatalogNav() {
    const root = document.querySelector('[data-catalog]');
    if (!root || !window.fetch || !window.DOMParser || !history.pushState) return;

    const path = location.pathname;
    history.replaceState({ catalog: true }, '', location.href);

    root.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');
        if (!link || event.defaultPrevented || event.button !== 0) return;
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if ((link.target && link.target !== '_self') || link.hasAttribute('download')) return;

        const url = new URL(link.href, location.href);
        if (url.origin !== location.origin || url.pathname !== path) return;

        event.preventDefault();
        play(link.classList.contains('book') ? 'buka-buku' : 'kertas');
        navigate(url, { push: true, toResults: Boolean(link.closest('.pagination')) });
    });

    root.addEventListener('submit', (event) => {
        const form = event.target;
        if (event.defaultPrevented || form.method.toLowerCase() !== 'get') return;

        const url = new URL(form.action, location.href);
        if (url.origin !== location.origin || url.pathname !== path) return;

        event.preventDefault();
        // Parameter kosong dibuang supaya URL tetap rapi.
        const params = new URLSearchParams();
        for (const [key, value] of new FormData(form)) {
            if (value !== '') params.append(key, value);
        }
        url.search = params.toString();
        play('kertas');
        navigate(url, { push: true });
    });

    window.addEventListener('popstate', (event) => {
        if (event.state?.catalog) navigate(new URL(location.href), { push: false });
    });
}

async function navigate(url, { push, toResults = false }) {
    const root = document.querySelector('[data-catalog]');
    controller?.abort();
    controller = new AbortController();
    root.setAttribute('aria-busy', 'true');

    let html;
    try {
        const response = await fetch(url, {
            headers: { Accept: 'text/html' },
            credentials: 'same-origin',
            signal: controller.signal,
        });
        if (!response.ok || new URL(response.url).pathname !== url.pathname) throw new Error('fallback');
        html = await response.text();
    } catch (error) {
        if (error.name !== 'AbortError') location.assign(url.href);
        return;
    }

    const doc = new DOMParser().parseFromString(html, 'text/html');
    const next = doc.querySelector('[data-catalog]');
    if (!next) {
        location.assign(url.href);
        return;
    }

    if (push) history.pushState({ catalog: true }, '', url.href);
    document.title = doc.title;
    swap(root, next);
    root.removeAttribute('aria-busy');

    const status = root.querySelector('[data-catalog-status]');
    const heading = root.querySelector('#hasil');
    if (status && heading) status.textContent = heading.textContent.replace(/\s+/g, ' ').trim();

    if (toResults && heading) {
        heading.scrollIntoView({ behavior: reduceMotion() ? 'auto' : 'smooth', block: 'start' });
    }
}

function swap(root, next) {
    // Buku lama diperbarui, bukan diganti, supaya perubahan tinggi dan status aktif beranimasi.
    const books = root.querySelectorAll('.bookshelf .book');
    const nextBooks = next.querySelectorAll('.bookshelf .book');
    if (books.length && books.length === nextBooks.length) {
        books.forEach((book, i) => {
            const incoming = nextBooks[i];
            for (const attr of ['href', 'class', 'style', 'aria-label', 'aria-current']) {
                if (incoming.hasAttribute(attr)) book.setAttribute(attr, incoming.getAttribute(attr));
                else book.removeAttribute(attr);
            }
            if (book.innerHTML !== incoming.innerHTML) book.innerHTML = incoming.innerHTML;
        });
    } else {
        replace(root, next, '.bookshelf');
    }

    const searchFocused = document.activeElement?.id === 'q';
    replace(root, next, '.program-switch');
    replace(root, next, '.search-hero');
    const results = replace(root, next, '[data-catalog-results]');

    if (searchFocused) {
        const input = root.querySelector('#q');
        input?.focus();
        input?.setSelectionRange(input.value.length, input.value.length);
    }

    if (results && !reduceMotion()) {
        results.classList.add('soft-enter');
        results.addEventListener('animationend', () => results.classList.remove('soft-enter'), { once: true });
    }
}

function replace(root, next, selector) {
    const current = root.querySelector(selector);
    const incoming = next.querySelector(selector);
    if (!current || !incoming) return null;
    const node = document.importNode(incoming, true);
    current.replaceWith(node);
    return node;
}
