@extends('layouts.app')
@section('title', 'Mata kuliah')
@section('staff', true)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">Mata kuliah</h1>
        <p class="text-secondary small mb-0">Kurikulum {{ \App\Support\Programs::sentence() }}. {{ $courses->total() }} mata kuliah.</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#impor" aria-expanded="{{ $errors->import->any() ? 'true' : 'false' }}" aria-controls="impor">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i>Impor Excel/CSV
        </button>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
    </div>
</div>

<div id="impor" @class(['collapse mb-3', 'show' => $errors->import->any()])>
    <form method="POST" action="{{ route('admin.courses.import') }}" enctype="multipart/form-data" class="panel panel-body" novalidate>
        @csrf
        <div class="row g-2 align-items-end">
            <div class="col-md-7">
                <label for="importFile" class="form-label">Berkas .xlsx, .xls, atau .csv</label>
                <input type="file" id="importFile" name="file" accept=".xlsx,.xls,.csv" class="form-control form-control-sm @if ($errors->import->any()) is-invalid @endif">
                @if ($errors->import->any())<div class="invalid-feedback">{{ $errors->import->first() }}</div>@endif
            </div>
            <div class="col-md-5 d-flex gap-2">
                <button class="btn btn-primary btn-sm">Impor</button>
                <a href="{{ route('admin.courses.template') }}" class="btn btn-quiet btn-sm"><i class="bi bi-download me-1"></i>Unduh templat</a>
            </div>
        </div>
        <p class="form-text mb-0 mt-2">Kolom baris pertama: kode, nama, semester, sks, prodi (opsional: 5025/IF, 5053/RPL, 5054/RKA, kosong = bersama), pilihan (opsional: ya/tidak). Kode yang sudah ada akan diperbarui.</p>
    </form>
</div>

<form method="GET" class="d-flex gap-2 mb-3">
    <label for="cq" class="visually-hidden">Cari</label>
    <input id="cq" type="search" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari kode atau nama">
    <label for="cs" class="visually-hidden">Semester</label>
    <select id="cs" name="semester" class="form-select form-select-sm w-auto">
        <option value="">Semua semester</option>
        @foreach (range(1, 8) as $s)<option value="{{ $s }}" @selected($semester === $s)>Semester {{ $s }}</option>@endforeach
    </select>
    <label for="cp" class="visually-hidden">Prodi</label>
    <select id="cp" name="prodi" class="form-select form-select-sm w-auto">
        <option value="">Semua prodi</option>
        @foreach (\App\Support\Programs::all() as $code => $p)<option value="{{ $code }}" @selected($program === (string) $code)>{{ $p['short'] }}</option>@endforeach
        <option value="bersama" @selected($program === 'bersama')>Bersama</option>
    </select>
    <button class="btn btn-outline-primary btn-sm">Cari</button>
</form>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-dense table-hover">
            <thead>
                <tr><th>Kode</th><th>Nama</th><th>Prodi</th><th class="text-center">Smt</th><th class="text-center">SKS</th><th class="text-end">Materi tayang</th><th class="text-end">Total materi</th><th class="text-end">Moderator</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($courses as $c)
                    <tr>
                        <td class="fw-semibold tabular">{{ $c->code }}</td>
                        <td>{{ $c->name }} @if ($c->is_elective)<span class="badge text-bg-light border ms-1">Pilihan</span>@endif</td>
                        <td><span @class(['program-tag', 'is-shared' => $c->isShared()]) title="{{ $c->programName() }}">{{ $c->programShort() }}</span></td>
                        <td class="text-center">{{ $c->semester }}</td>
                        <td class="text-center">{{ $c->sks }}</td>
                        <td class="text-end tabular">{{ $c->approved_materials_count }}</td>
                        <td class="text-end tabular">{{ $c->materials_count }}</td>
                        <td class="text-end tabular">@if ($c->moderators_count){{ $c->moderators_count }}@else<span class="text-warning" title="Belum ada moderator">0</span>@endif</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.courses.edit', $c) }}" class="btn btn-quiet btn-sm">Ubah</a>
                            @if ($c->materials_count === 0)
                                <form method="POST" action="{{ route('admin.courses.destroy', $c) }}" class="d-inline" data-confirm="Hapus mata kuliah {{ $c->name }}?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-quiet btn-sm text-danger">Hapus</button>
                                </form>
                            @else
                                <span class="d-inline-block text-secondary px-2" style="width: 4.2rem" title="Tidak bisa dihapus karena masih punya materi">dipakai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9"><x-empty icon="journal" title="Tidak ada mata kuliah yang cocok." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $courses->links() }}</div>
@endsection
