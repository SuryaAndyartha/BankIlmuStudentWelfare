@php($u = auth()->user())
<nav class="navbar navbar-expand-lg navbar-dark app-nav py-0" aria-label="Navigasi utama">
    <div class="container-xl">
        <a class="navbar-brand py-2" href="{{ $u ? route('materials.index') : route('home') }}">
            <span class="brand-mark" aria-hidden="true">BI</span>
            <span>Bank Ilmu <span class="brand-sub">{{ config('bankilmu.organization') }}</span></span>
        </a>

        @auth
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama" aria-controls="navUtama" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navUtama">
                <ul class="navbar-nav me-auto ms-lg-4 gap-lg-3">
                    <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('materials.index', 'materials.show')]) href="{{ route('materials.index') }}">Katalog</a></li>
                    <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('requests.*')]) href="{{ route('requests.index') }}">Permintaan</a></li>
                    <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('leaderboard')]) href="{{ route('leaderboard') }}">Kontributor</a></li>
                    <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs('dashboard')]) href="{{ route('dashboard') }}">Dasbor</a></li>
                    @can('staff')
                        <li class="nav-item" data-soft-region="nav-kelola">
                            <a @class(['nav-link', 'active' => request()->routeIs('moderation.*', 'reports.*', 'admin.*')]) href="{{ route('moderation.queue') }}">
                                Kelola @if ($navPending + $navReports > 0)<span class="nav-count">{{ $navPending + $navReports }}</span>@endif
                            </a>
                        </li>
                    @endcan
                </ul>
                <div class="d-flex align-items-lg-center flex-column flex-lg-row gap-2 gap-lg-3 pb-3 pb-lg-0">
                    <a href="{{ route('materials.create') }}" class="btn btn-gold btn-sm"><i class="bi bi-upload me-1" aria-hidden="true"></i> Unggah materi</a>
                    {{-- Muncul setelah JavaScript siap (theme.js & sound.js). --}}
                    <button type="button" class="nav-link text-white-50 px-0 border-0 bg-transparent text-start lamp-toggle" data-theme-toggle hidden aria-pressed="false" aria-label="Mode malam lampu meja">
                        <i class="bi bi-lamp fs-5" aria-hidden="true"></i>
                        <span class="d-lg-none ms-1">Lampu meja</span>
                    </button>
                    <button type="button" class="nav-link text-white-50 px-0 border-0 bg-transparent text-start" data-sound-toggle hidden aria-pressed="true" aria-label="Suara interaksi">
                        <i class="bi bi-volume-up fs-5" aria-hidden="true"></i>
                        <span class="d-lg-none ms-1">Suara</span>
                    </button>
                    <a href="{{ route('notifications.index') }}" class="nav-link text-white-50 px-0 position-relative" data-soft-region="nav-notif" aria-label="Notifikasi{{ $navUnread ? ", {$navUnread} belum dibaca" : '' }}">
                        <i class="bi bi-bell fs-5" aria-hidden="true"></i>
                        <span class="d-lg-none ms-1">Notifikasi</span>
                        @if ($navUnread)<span class="nav-count">{{ $navUnread > 9 ? '9+' : $navUnread }}</span>@endif
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-link text-white text-decoration-none p-0 d-flex align-items-center gap-2 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="avatar bg-white">{{ $u->initials() }}</span>
                            <span class="small d-lg-none d-xl-inline">{{ \Illuminate\Support\Str::words($u->name, 2, '') }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li class="px-3 py-2 small">
                                <strong class="d-block">{{ $u->name }}</strong>
                                <span class="text-secondary">{{ $u->role->label }}{{ $u->nrp ? ' | '.$u->nrp : '' }}</span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('materials.mine') }}"><i class="bi bi-folder2 me-2"></i>Materi saya</a></li>
                            <li><a class="dropdown-item" href="{{ route('bookmarks.index') }}"><i class="bi bi-bookmark me-2"></i>Tersimpan</a></li>
                            <li><a class="dropdown-item" href="{{ route('certificates.mine') }}"><i class="bi bi-award me-2"></i>Sertifikat</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        @else
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-link text-white-50 px-1 border-0 lamp-toggle" data-theme-toggle hidden aria-pressed="false" aria-label="Mode malam lampu meja">
                    <i class="bi bi-lamp fs-5" aria-hidden="true"></i>
                </button>
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-gold">Daftar</a>
            </div>
        @endauth
    </div>
</nav>
