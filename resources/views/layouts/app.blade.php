<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ trim($__env->yieldContent('title')) ? trim($__env->yieldContent('title')).' | ' : '' }}Bank Ilmu {{ config('bankilmu.himpunan') }}</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @include('partials.head-extras')
</head>
<body @hasSection('staff') class="layout-staff" @endif>
    <a href="#konten" class="visually-hidden-focusable position-absolute top-0 start-0 m-2 btn btn-gold btn-sm" style="z-index: 2000">Lewati ke konten</a>

    @include('partials.nav')

    <main id="konten">
        @hasSection('staff')
            <div class="container-xl">
                <div class="staff-shell">
                    <aside>@include('partials.staff-nav')</aside>
                    <div class="min-w-0">
                        <div data-soft-region="flash">@include('partials.flash')</div>
                        @yield('content')
                    </div>
                </div>
            </div>
        @else
            <div data-soft-region="flash">@include('partials.flash', ['wrap' => true])</div>
            @yield('content')
        @endif
    </main>

    <footer class="app-footer">
        <div class="container-xl d-flex flex-wrap justify-content-between gap-2">
            <span>Bank Ilmu dikelola {{ config('bankilmu.organization_full') }}.</span>
            <span>Materi berasal dari mahasiswa dan ditinjau moderator sebelum tayang.</span>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
