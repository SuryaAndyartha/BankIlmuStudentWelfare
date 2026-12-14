<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Bank Ilmu {{ config('bankilmu.himpunan') }}</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
<div class="auth-shell">
    <aside class="auth-aside">
        <a href="{{ route('home') }}" class="d-flex align-items-center gap-3 text-white text-decoration-none">
            <span class="brand-mark brand-mark-lg" aria-hidden="true">BI</span>
            <span>
                <strong class="d-block fs-5">Bank Ilmu</strong>
                <small class="text-white-50">{{ config('bankilmu.organization') }}</small>
            </span>
        </a>
        <div class="auth-aside-text">
            <h1>Materi kuliah dari kakak tingkat, ditata per semester.</h1>
            <p class="mb-0">Catatan, soal ujian, modul praktikum, dan rangkuman yang diunggah mahasiswa {{ \App\Support\Programs::sentence() }}, lalu ditinjau pengurus {{ config('bankilmu.organization') }} sebelum tayang.</p>
        </div>
        <div class="shelf" aria-hidden="true">
            @foreach ([.6, .9, .4, 1, .7, .5, .8, .3] as $i => $fill)
                <span class="spine" style="--fill: {{ $fill }}"><span class="spine-num">{{ $i + 1 }}</span><span></span></span>
            @endforeach
        </div>
    </aside>
    <main class="auth-main">
        <div class="auth-card">
            @if (session('status'))
                <div class="alert alert-success small" role="status">{{ session('status') }}</div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
