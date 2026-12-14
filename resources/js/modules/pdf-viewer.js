import * as pdfjsLib from 'pdfjs-dist';
import workerUrl from 'pdfjs-dist/build/pdf.worker.min.mjs?url';

pdfjsLib.GlobalWorkerOptions.workerSrc = workerUrl;

/**
 * Penampil PDF ringan: halaman dirender ke <canvas> saat mendekati layar.
 * Markup: <div data-pdf-viewer data-src="/materi/1/pratinjau"> ... </div>
 */
export function initPdfViewers() {
    document.querySelectorAll('[data-pdf-viewer]').forEach(setup);
}

async function setup(root) {
    const pagesEl = root.querySelector('[data-pdf-pages]');
    const statusEl = root.querySelector('[data-pdf-status]');
    const zoomLabel = root.querySelector('[data-pdf-zoom-label]');
    let scale = 1;
    let doc;

    try {
        doc = await pdfjsLib.getDocument({ url: root.dataset.src, withCredentials: true }).promise;
    } catch (e) {
        root.classList.add('is-error');
        if (statusEl) statusEl.textContent = 'Pratinjau gagal dimuat. Unduh berkas untuk membukanya.';
        return;
    }

    if (statusEl) statusEl.textContent = `${doc.numPages} halaman`;

    const render = async (pageEl) => {
        if (pageEl.dataset.rendered === String(scale)) return;
        const page = await doc.getPage(Number(pageEl.dataset.page));
        const fit = (pagesEl.clientWidth - 2) / page.getViewport({ scale: 1 }).width;
        const viewport = page.getViewport({ scale: fit * scale });
        const ratio = window.devicePixelRatio || 1;
        const canvas = pageEl.querySelector('canvas');
        canvas.width = Math.floor(viewport.width * ratio);
        canvas.height = Math.floor(viewport.height * ratio);
        canvas.style.width = `${Math.floor(viewport.width)}px`;
        canvas.style.height = `${Math.floor(viewport.height)}px`;
        pageEl.style.minHeight = '';
        await page.render({
            canvas,
            canvasContext: canvas.getContext('2d'),
            viewport,
            transform: ratio !== 1 ? [ratio, 0, 0, ratio, 0, 0] : null,
        }).promise;
        pageEl.dataset.rendered = String(scale);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => entry.isIntersecting && render(entry.target));
    }, { root: pagesEl, rootMargin: '400px 0px' });

    for (let n = 1; n <= doc.numPages; n += 1) {
        const pageEl = document.createElement('div');
        pageEl.className = 'pdf-page';
        pageEl.dataset.page = n;
        pageEl.style.minHeight = '420px';
        pageEl.setAttribute('aria-label', `Halaman ${n}`);
        pageEl.appendChild(document.createElement('canvas'));
        pagesEl.appendChild(pageEl);
        observer.observe(pageEl);
    }

    const rerender = () => {
        if (zoomLabel) zoomLabel.textContent = `${Math.round(scale * 100)}%`;
        pagesEl.querySelectorAll('.pdf-page').forEach((p) => {
            const rect = p.getBoundingClientRect();
            const box = pagesEl.getBoundingClientRect();
            if (rect.bottom > box.top - 400 && rect.top < box.bottom + 400) render(p);
        });
    };

    root.querySelector('[data-pdf-zoom="in"]')?.addEventListener('click', () => { scale = Math.min(2.5, scale + 0.25); rerender(); });
    root.querySelector('[data-pdf-zoom="out"]')?.addEventListener('click', () => { scale = Math.max(0.5, scale - 0.25); rerender(); });
    root.querySelector('[data-pdf-zoom="fit"]')?.addEventListener('click', () => { scale = 1; rerender(); });
}
