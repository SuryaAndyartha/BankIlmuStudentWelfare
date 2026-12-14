@extends('layouts.app')
@section('title', 'Katalog materi')

@php
    $active = $filters['semester'] ?? null;
    $query = fn (array $over = []) => array_filter(array_merge(request()->except('page'), $over), fn ($v) => $v !== null && $v !== '' && $v !== []);
    $activeCount = collect(['q', 'semester', 'matkul', 'jenis', 'tahun'])->filter(fn ($k) => ! empty($filters[$k]))->count();
    $coursesInView = $active ? $courses->where('semester', (int) $active) : $courses;
@endphp

@section('content')
<div class="container-xl" data-catalog>
    <p class="visually-hidden" aria-live="polite" data-catalog-status></p>
    <div class="page-head">
        <h1>Katalog materi</h1>
        <p>Pilih semester di rak, atau cari langsung dengan nama mata kuliah, kode, topik, atau nama dosen.</p>
    </div>

    <div class="shelf-wrap mb-4">
        <nav class="program-switch mb-3" aria-label="Pilih prodi">
            {{-- Kunci kode prodi ("5025") menjadi integer di array PHP, jadi dibandingkan sebagai string. --}}
            @foreach (['semua' => 'Semua prodi'] + collect(\App\Support\Programs::all())->map(fn ($p) => $p['name'])->all() as $code => $label)
                @php($code = (string) $code)
                <a href="{{ route('materials.index', $query(['prodi' => $code, 'matkul' => null])) }}"
                   @class(['program-option', 'is-active' => $program === $code]) @if ($program === $code) aria-current="true" @endif>
                    @if ($code !== 'semua')<span class="program-code">{{ \App\Support\Programs::short($code) }}</span>@endif
                    <span class="program-name">{{ $label }}</span>
                    @if ($code === $ownProgram)<span class="visually-hidden">(prodi Anda)</span><i class="bi bi-person-fill program-own" aria-hidden="true" title="Prodi Anda"></i>@endif
                </a>
            @endforeach
        </nav>
        <form method="GET" action="{{ route('materials.index') }}" class="search-hero position-relative mb-4" role="search">
            @foreach (request()->except(['q', 'page']) as $k => $v)
                @if (is_array($v))
                    @foreach ($v as $vv)<input type="hidden" name="{{ $k }}[]" value="{{ $vv }}">@endforeach
                @else
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endif
            @endforeach
            <label for="q" class="visually-hidden">Cari materi</label>
            <i class="bi bi-search" aria-hidden="true"></i>
            <input id="q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Cari mata kuliah, kode, topik, atau dosen">
        </form>
        @include('partials.shelf', [
            'shelf' => $shelf,
            'active' => $active,
            'link' => fn ($s) => route('materials.index', $query(['semester' => (int) $active === $s ? null : $s, 'matkul' => null])),
        ])
    </div>

    <div class="row g-4" data-catalog-results>
        <aside class="col-lg-3">
            <button class="btn btn-outline-primary w-100 d-lg-none mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#filterPanel" data-sound-click="kertas" aria-expanded="false" aria-controls="filterPanel">
                <i class="bi bi-sliders me-1"></i> Filter @if ($activeCount)({{ $activeCount }} aktif)@endif
            </button>
            <form method="GET" action="{{ route('materials.index') }}" id="filterPanel" class="collapse d-lg-block filter-panel panel panel-body">
                <input type="hidden" name="q" value="{{ $filters['q'] ?? '' }}">
                <input type="hidden" name="urut" value="{{ $sort }}">
                <input type="hidden" name="prodi" value="{{ $program }}">

                <div class="mb-3">
                    <label for="semester" class="filter-title d-block">Semester</label>
                    <select id="semester" name="semester" class="form-select form-select-sm">
                        <option value="">Semua semester</option>
                        @foreach (range(1, 8) as $s)
                            <option value="{{ $s }}" @selected((int) $active === $s)>Semester {{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="matkul" class="filter-title d-block">Mata kuliah</label>
                    <select id="matkul" name="matkul" class="form-select form-select-sm">
                        <option value="">Semua mata kuliah</option>
                        @foreach ($coursesInView->groupBy('semester') as $sem => $list)
                            <optgroup label="Semester {{ $sem }}">
                                @foreach ($list as $c)
                                    <option value="{{ $c->id }}" @selected((int) ($filters['matkul'] ?? 0) === $c->id)>{{ $c->name }} ({{ $c->approved_materials_count }})</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <fieldset class="mb-3">
                    <legend class="filter-title">Jenis materi</legend>
                    @foreach ($types as $t)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="jenis[]" value="{{ $t->id }}" id="jenis{{ $t->id }}"
                                   @checked(in_array($t->id, array_map('intval', $filters['jenis'] ?? []), true))>
                            <label class="form-check-label" for="jenis{{ $t->id }}">{{ $t->name }}</label>
                        </div>
                    @endforeach
                </fieldset>

                <div class="mb-3">
                    <label for="tahun" class="filter-title d-block">Tahun ajaran</label>
                    <select id="tahun" name="tahun" class="form-select form-select-sm">
                        <option value="">Semua tahun</option>
                        @foreach ($years as $y)
                            <option value="{{ $y }}" @selected(($filters['tahun'] ?? '') === $y)>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary btn-sm flex-grow-1">Terapkan filter</button>
                    @if ($activeCount)
                        <a href="{{ route('materials.index') }}" class="btn btn-quiet btn-sm">Reset</a>
                    @endif
                </div>
            </form>
        </aside>

        <section class="col-lg-9" aria-labelledby="hasil">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                <h2 id="hasil" class="h6 mb-0 text-secondary fw-semibold">
                    {{ $materials->total() }} materi
                    @if ($active) di semester {{ $active }}@endif
                    @if (! empty($filters['q'])) untuk "{{ $filters['q'] }}"@endif
                    @if ($program !== 'semua')
                        <span class="fw-normal">dari {{ \App\Support\Programs::name($program) }} dan mata kuliah bersama.
                            <a href="{{ route('materials.index', $query(['prodi' => 'semua', 'matkul' => null])) }}">Lihat semua prodi</a></span>
                    @endif
                </h2>
                <form method="GET" action="{{ route('materials.index') }}" class="d-flex align-items-center gap-2">
                    @foreach (request()->except(['urut', 'page']) as $k => $v)
                        @if (is_array($v))
                            @foreach ($v as $vv)<input type="hidden" name="{{ $k }}[]" value="{{ $vv }}">@endforeach
                        @else
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endif
                    @endforeach
                    <label for="urut" class="small text-secondary text-nowrap">Urutkan</label>
                    <select id="urut" name="urut" class="form-select form-select-sm" onchange="this.form.requestSubmit()">
                        @foreach ($sorts as $key => $label)
                            <option value="{{ $key }}" @selected($sort === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <noscript><button class="btn btn-sm btn-primary">Urutkan</button></noscript>
                </form>
            </div>

            <div class="panel paper-stack">
                @if ($materials->isEmpty())
                    <x-empty icon="search" title="Belum ada materi yang cocok.">
                        Coba kata kunci lain atau longgarkan filter. Bila memang belum ada, <a href="{{ route('requests.index') }}">ajukan permintaan materi</a>.
                    </x-empty>
                @else
                    <ul class="entry-list">
                        @foreach ($materials as $material)
                            <x-entry :material="$material" :bookmarked="in_array($material->id, $bookmarked, true)" />
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="mt-3">{{ $materials->links() }}</div>
        </section>
    </div>
</div>
@endsection
