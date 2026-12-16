@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<section class="home-hero">
    <div class="container-xl">
        <div class="row g-4 align-items-end">
            <div class="col-lg-7">
                <h1 class="mb-3">Bahkan di zaman AI, pembedanya tetap kamu.</h1>
                <p class="lead mb-4">Bank Ilmu mengumpulkan catatan kuliah, soal ujian, modul praktikum, dan rangkuman dari mahasiswa {{ \App\Support\Programs::sentence() }} ITS. Setiap materi ditinjau pengurus {{ config('bankilmu.organization') }} sebelum tayang.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('register') }}" class="btn btn-gold btn-lg px-4">Daftar dengan email ITS</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">Masuk</a>
                </div>
            </div>
            <div class="col-lg-5">
                <dl class="row g-0 text-white mb-0 small">
                    <div class="col-4 border-start border-secondary-subtle ps-3">
                        <dt class="fw-normal text-white-50">Materi tayang</dt>
                        <dd class="fs-3 fw-800 mb-0 tabular">{{ $stats['materials'] }}</dd>
                    </div>
                    <div class="col-4 border-start border-secondary-subtle ps-3">
                        <dt class="fw-normal text-white-50">Mata kuliah</dt>
                        <dd class="fs-3 fw-800 mb-0 tabular">{{ $stats['courses'] }}</dd>
                    </div>
                    <div class="col-4 border-start border-secondary-subtle ps-3">
                        <dt class="fw-normal text-white-50">Kontributor</dt>
                        <dd class="fs-3 fw-800 mb-0 tabular">{{ $stats['contributors'] }}</dd>
                    </div>
                </dl>
            </div>
        </div>
        @include('partials.shelf', ['shelf' => $shelf, 'active' => null, 'link' => fn ($s) => route('materials.index', ['semester' => $s])])
    </div>
</section>

<section class="container-xl py-5">
    <div class="row g-5">
        <div class="col-lg-4">
            <h2 class="h3">Cara kerjanya</h2>
            <ol class="ps-3 text-secondary">
                <li class="mb-2"><strong class="text-body">Daftar</strong> dengan email NRP{{ '@'.config('bankilmu.email_domain') }}.</li>
                <li class="mb-2"><strong class="text-body">Unggah</strong> catatan atau soal. Berkas besar cukup dibagikan lewat link Google Drive.</li>
                <li class="mb-2"><strong class="text-body">Moderator</strong> mata kuliah meninjau materi, lalu materi tampil di katalog.</li>
                <li><strong class="text-body">Belum ada materinya?</strong> Ajukan permintaan dan kumpulkan dukungan teman sekelas.</li>
            </ol>
        </div>
        <div class="col-lg-8">
            <div class="panel">
                <div class="panel-head"><h2>Baru tayang</h2><span class="small text-secondary">Masuk untuk membuka dan mengunduh</span></div>
                <ul class="entry-list">
                    @forelse ($latest as $m)
                        <li class="entry">
                            <div class="entry-icon" aria-hidden="true"><i class="bi bi-{{ $m->type->icon }}"></i></div>
                            <div class="min-w-0">
                                <span class="type-tag mb-1">{{ $m->type->name }}</span>
                                <h3 class="entry-title"><a href="{{ route('materials.show', $m) }}">{{ $m->title }}</a></h3>
                                <div class="entry-course"><span class="code">{{ $m->course->code }}</span> {{ $m->course->name }}</div>
                            </div>
                            <div class="entry-meta"><span>{{ $m->reviewed_at?->diffForHumans() }}</span></div>
                        </li>
                    @empty
                        <li><x-empty icon="journal" title="Belum ada materi yang tayang." /></li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
