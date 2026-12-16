{{-- Pulihkan mode malam "lampu meja" sebelum render pertama agar tidak berkedip terang. --}}
<script>
    try {
        if (localStorage.getItem('bi-theme') === 'dark') document.documentElement.dataset.theme = 'dark';
    } catch (e) { /* abaikan */ }
</script>
{{-- Font dimuat lebih awal supaya judul tidak sempat tampil dengan huruf cadangan lalu berganti. --}}
<link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('node_modules/@fontsource-variable/fraunces/files/fraunces-latin-soft-normal.woff2') }}">
<link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset('node_modules/@fontsource-variable/plus-jakarta-sans/files/plus-jakarta-sans-latin-wght-normal.woff2') }}">
{{--
    Browser yang mendukung (Chrome/Edge) mengambil halaman tujuan lebih dulu saat tautan
    di-hover/ditekan, jadi klik terasa instan. Rute GET yang punya efek samping atau berat
    (unduh, pratinjau berkas, laporan PDF, templat) dikecualikan; tautan bisa menolak
    lewat atribut data-no-prefetch.
--}}
<script type="speculationrules">
{"prefetch": [{"where": {"and": [
    {"href_matches": "/*"},
    {"not": {"href_matches": "/materi/*/unduh"}},
    {"not": {"href_matches": "/materi/*/pratinjau"}},
    {"not": {"href_matches": "/sertifikat/*/unduh"}},
    {"not": {"href_matches": "/laporan/*"}},
    {"not": {"href_matches": "/admin/mata-kuliah/templat-impor"}},
    {"not": {"href_matches": "/logout"}},
    {"not": {"selector_matches": "[download], [target=_blank], [data-no-prefetch]"}}
]}, "eagerness": "moderate"}]}
</script>
{{-- Halaman baru baru tampil setelah isi utamanya terbaca, supaya transisi tidak terputus. --}}
<link rel="expect" href="#konten" blocking="render">
{{-- Bila halaman ini hasil kiriman formulir bersuara, unduh suaranya sedini mungkin (lihat sound.js). --}}
<script>
    try {
        const pending = JSON.parse(sessionStorage.getItem('bi-sound-next') || 'null');
        if (pending && Date.now() - pending.at < 30000) {
            const get = (name) => fetch(`/sound/${name}.mp3`).then((r) => (r.ok ? r.arrayBuffer() : null)).catch(() => null);
            window.__biSoundPrefetch = { [pending.name]: get(pending.name), gagal: get('gagal') };
        }
    } catch (e) { /* abaikan */ }
</script>
{{-- Transisi yang dibatalkan browser (mis. tab tersembunyi) tidak perlu jadi error di console. --}}
<script>
    for (const type of ['pageswap', 'pagereveal']) {
        window.addEventListener(type, (e) => {
            const t = e.viewTransition;
            if (t) [t.ready, t.finished, t.updateCallbackDone].forEach((p) => p?.catch(() => {}));
        });
    }
</script>
