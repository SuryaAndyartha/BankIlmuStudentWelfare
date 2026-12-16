@extends('layouts.app')
@php
    $editing = $material->exists;
    $currentFile = $editing ? $material->file : null;
    $source = old('source', $currentFile?->isExternal() ? 'link' : 'file');
    $isStaff = auth()->user()->isStaff();
@endphp
@section('title', $editing ? 'Ubah materi' : 'Unggah materi')

@section('content')
<div class="container-xl">
    <div class="page-head">
        <h1>{{ $editing ? 'Ubah materi' : 'Unggah materi' }}</h1>
        <p>{{ $editing
            ? 'Perbarui keterangan atau ganti berkasnya.'
            : 'Materi dari mahasiswa masuk antrean moderasi dulu. Anda akan mendapat notifikasi setelah ditinjau.' }}</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <form method="POST" action="{{ $editing ? route('materials.update', $material) : route('materials.store') }}" enctype="multipart/form-data" data-soft-form data-sound="berhasil" data-soft-region="upload-form" class="panel panel-body paper-notebook paper-stack" novalidate>
                @csrf
                @if ($editing) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="course_id" class="form-label">Mata kuliah</label>
                        <select id="course_id" name="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                            <option value="">Pilih mata kuliah</option>
                            @foreach ($courses as $sem => $list)
                                <optgroup label="Semester {{ $sem }}">
                                    @foreach ($list as $c)
                                        <option value="{{ $c->id }}" @selected((int) old('course_id', $material->course_id) === $c->id)>{{ $c->code }} {{ $c->name }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('course_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5">
                        <label for="material_type_id" class="form-label">Jenis materi</label>
                        <select id="material_type_id" name="material_type_id" class="form-select @error('material_type_id') is-invalid @enderror" required>
                            <option value="">Pilih jenis</option>
                            @foreach ($types as $t)
                                <option value="{{ $t->id }}" @selected((int) old('material_type_id', $material->material_type_id) === $t->id)>{{ $t->name }}</option>
                            @endforeach
                        </select>
                        @error('material_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="title" class="form-label">Judul</label>
                        <input id="title" name="title" type="text" maxlength="160" value="{{ old('title', $material->title) }}"
                               class="form-control @error('title') is-invalid @enderror" placeholder="Contoh: Catatan Struktur Data: pohon AVL dan rotasi" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@else<div class="form-text">Sebut topik utamanya supaya mudah dicari.</div>@enderror
                    </div>

                    <div class="col-md-5">
                        <label for="academic_year" class="form-label">Tahun ajaran</label>
                        <input id="academic_year" name="academic_year" list="tahunAjaran" value="{{ old('academic_year', $material->academic_year) }}"
                               class="form-control @error('academic_year') is-invalid @enderror" placeholder="2025/2026" required>
                        <datalist id="tahunAjaran">@foreach ($years as $y)<option value="{{ $y }}">@endforeach</datalist>
                        @error('academic_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-7">
                        <label for="lecturer" class="form-label">Dosen pengampu <span class="text-secondary fw-normal">(opsional)</span></label>
                        <input id="lecturer" name="lecturer" type="text" value="{{ old('lecturer', $material->lecturer) }}" class="form-control @error('lecturer') is-invalid @enderror">
                        @error('lecturer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Deskripsi <span class="text-secondary fw-normal">(opsional)</span></label>
                        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Pertemuan berapa, bab apa saja, dan hal yang perlu diketahui pemakai.">{{ old('description', $material->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <x-anonymous-toggle class="mt-3" label="Unggah sebagai anonim" :checked="$editing ? $material->is_anonymous : auth()->user()->anonymous_by_default" />
                    </div>

                    <fieldset class="col-12" data-source-switch>
                        <legend class="form-label">Berkas</legend>
                        <div class="btn-group mb-3" role="group" aria-label="Sumber berkas">
                            <input type="radio" class="btn-check" name="source" id="srcFile" value="file" @checked($source === 'file')>
                            <label class="btn btn-outline-primary btn-sm" for="srcFile"><i class="bi bi-upload me-1"></i>Unggah berkas</label>
                            <input type="radio" class="btn-check" name="source" id="srcLink" value="link" @checked($source === 'link')>
                            <label class="btn btn-outline-primary btn-sm" for="srcLink"><i class="bi bi-link-45deg me-1"></i>Link Google Drive</label>
                        </div>

                        <div data-source-panel="file">
                            @if ($currentFile && ! $currentFile->isExternal())
                                <p class="small mb-2">Berkas sekarang: <strong>{{ $currentFile->original_name }}</strong> ({{ $currentFile->humanSize() }}). Biarkan kosong bila tidak diganti.</p>
                            @endif
                            <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror"
                                   accept=".{{ implode(',.', $extensions) }}" aria-describedby="fileHelp">
                            @error('file')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                    @if (session('duplicate_material_id'))
                                        <a href="{{ route('materials.show', session('duplicate_material_id')) }}">Lihat materi yang sudah ada</a>.
                                    @endif
                                </div>
                            @else
                                <div id="fileHelp" class="form-text">Maksimal {{ rtrim(rtrim(number_format($maxMb, 1, ',', ''), '0'), ',') }} MB. PDF bisa dipratinjau langsung di halaman materi. Berkas yang sama persis dengan materi lain akan ditolak otomatis.</div>
                            @enderror
                        </div>

                        <div data-source-panel="link" hidden>
                            <input type="url" name="external_url" id="external_url" value="{{ old('external_url', $currentFile?->external_url) }}"
                                   class="form-control @error('external_url') is-invalid @enderror" placeholder="https://drive.google.com/…">
                            @error('external_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @else
                                <div class="form-text">Untuk berkas di atas {{ rtrim(rtrim(number_format($maxMb, 1, ',', ''), '0'), ',') }} MB. Pastikan akses link diatur ke "Siapa saja yang memiliki link".</div>
                            @enderror
                        </div>
                    </fieldset>
                </div>

                <hr class="my-4">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <button class="btn btn-gold px-4">{{ $editing ? 'Simpan perubahan' : 'Kirim untuk ditinjau' }}</button>
                    <a href="{{ $editing ? route('materials.show', $material) : route('materials.index') }}" class="btn btn-quiet">Batal</a>
                    @if ($editing && $material->status === 'rejected' && ! $isStaff)
                        <span class="small text-secondary">Menyimpan akan mengajukan ulang materi ke antrean moderasi.</span>
                    @endif
                </div>
            </form>
        </div>

        <aside class="col-lg-4">
            <div class="panel panel-body sticky-note small">
                <h2 class="h6">Sebelum mengunggah</h2>
                <ul class="ps-3 mb-0 text-secondary">
                    <li class="mb-2">Pastikan isi berkas bisa dibaca. Hasil pindaian yang buram biasanya ditolak.</li>
                    <li class="mb-2">Satu unggahan untuk satu topik atau satu ujian.</li>
                    <li class="mb-2">Cek katalog dulu. Berkas yang identik dengan materi lain ditolak otomatis.</li>
                    <li>Jenis berkas yang diterima: {{ implode(', ', $extensions) }}.</li>
                </ul>
            </div>
        </aside>
    </div>
</div>
@endsection
