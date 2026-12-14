@extends('layouts.app')
@section('title', 'Dasbor')

@section('content')
<div class="container-xl">
    <div class="page-head">
        <h1>Halo, {{ \Illuminate\Support\Str::words($user->name, 1, '') }}.</h1>
        <p>
            @if ($semester)
                Anda mahasiswa {{ $user->programName() }} angkatan {{ $user->angkatan }}, perkiraan sekarang semester {{ $semester }}. Berikut materi yang paling banyak dipakai di semester ini.
            @else
                Ringkasan aktivitas Anda di Bank Ilmu.
            @endif
        </p>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            @if ($semester)
                <section class="panel paper-stack mb-4" aria-labelledby="untukSemester">
                    <div class="panel-head">
                        <h2 id="untukSemester">Untuk semester {{ $semester }}</h2>
                        <a href="{{ route('materials.index', ['semester' => $semester]) }}" class="small">Lihat semua</a>
                    </div>
                    @if ($recommended->isEmpty())
                        <x-empty icon="journal" title="Belum ada materi untuk semester {{ $semester }}.">
                            <a href="{{ route('requests.index') }}">Ajukan permintaan</a> agar kakak tingkat tahu materi yang dibutuhkan.
                        </x-empty>
                    @else
                        <ul class="entry-list">
                            @foreach ($recommended as $material)
                                <x-entry :material="$material" />
                            @endforeach
                        </ul>
                    @endif
                    @if ($semesterCourses->isNotEmpty())
                        <div class="panel-body border-top">
                            <div class="small fw-semibold mb-2">Mata kuliah semester {{ $semester }}</div>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($semesterCourses as $c)
                                    <a href="{{ route('materials.index', ['matkul' => $c->id]) }}" class="btn btn-sm btn-outline-primary">{{ $c->name }} <span class="text-secondary">{{ $c->approved_materials_count }}</span></a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </section>
            @endif

            <section class="panel" aria-labelledby="dicari">
                <div class="panel-head"><h2 id="dicari">Paling banyak dicari teman-teman</h2><a href="{{ route('requests.index') }}" class="small">Semua permintaan</a></div>
                <ul class="list-unstyled mb-0">
                    @forelse ($trendingRequests as $req)
                        <li class="px-3 py-2 border-bottom d-flex gap-3 align-items-center">
                            <span class="fw-800 text-primary tabular" style="width:2rem">{{ $req->votes_count }}</span>
                            <span class="min-w-0">
                                <a href="{{ route('requests.show', $req) }}" class="fw-semibold">{{ $req->title }}</a>
                                <span class="d-block small text-secondary">{{ $req->course->name }}</span>
                            </span>
                        </li>
                    @empty
                        <li><x-empty icon="inbox" title="Belum ada permintaan terbuka." class="py-4" /></li>
                    @endforelse
                </ul>
            </section>
        </div>

        <aside class="col-lg-4">
            <div class="panel mb-4 taped">
                <div class="panel-head"><h2>Kontribusi Anda</h2><a href="{{ route('materials.mine') }}" class="small">Materi saya</a></div>
                <dl class="meta-list panel-body">
                    <dt>Tayang</dt><dd class="tabular">{{ $myCounts['approved'] ?? 0 }} materi</dd>
                    <dt>Ditinjau</dt><dd class="tabular">{{ $myCounts['pending'] ?? 0 }} materi</dd>
                    <dt>Ditolak</dt><dd class="tabular">{{ $myCounts['rejected'] ?? 0 }} materi</dd>
                    <dt>Diunduh</dt><dd class="tabular">{{ number_format($downloadsReceived, 0, ',', '.') }} kali</dd>
                </dl>
                <div class="panel-body border-top">
                    <a href="{{ route('materials.create') }}" class="btn btn-gold btn-sm w-100"><i class="bi bi-upload me-1"></i>Unggah materi</a>
                </div>
            </div>

            <div class="panel mb-4 sticky-note">
                <div class="panel-head"><h2>Notifikasi terbaru</h2><a href="{{ route('notifications.index') }}" class="small">Semua</a></div>
                <ul class="list-unstyled mb-0 small">
                    @forelse ($notifications as $n)
                        <li class="px-3 py-2 border-bottom d-flex gap-2 {{ $n->read_at ? '' : 'bg-gold-soft' }}">
                            <i class="bi bi-{{ $n->icon }} text-primary" aria-hidden="true"></i>
                            <span>{{ $n->message }}<span class="d-block text-secondary">{{ $n->created_at->diffForHumans() }}</span></span>
                        </li>
                    @empty
                        <li><x-empty icon="bell" title="Belum ada notifikasi." class="py-3" /></li>
                    @endforelse
                </ul>
            </div>

            <div class="panel">
                <div class="panel-head"><h2>Tersimpan</h2><a href="{{ route('bookmarks.index') }}" class="small">Semua</a></div>
                <ul class="list-unstyled mb-0 small">
                    @forelse ($bookmarks as $b)
                        <li class="px-3 py-2 border-bottom">
                            <a href="{{ route('materials.show', $b) }}" class="fw-semibold">{{ $b->title }}</a>
                            <span class="d-block text-secondary">{{ $b->course->name }} | {{ $b->type->name }}</span>
                        </li>
                    @empty
                        <li><x-empty icon="bookmark" title="Belum ada materi tersimpan." class="py-3" /></li>
                    @endforelse
                </ul>
            </div>
        </aside>
    </div>
</div>
@endsection
