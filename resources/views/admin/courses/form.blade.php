@extends('layouts.app')
@section('title', $course->exists ? 'Ubah mata kuliah' : 'Tambah mata kuliah')
@section('staff', true)

@section('content')
<h1 class="h3 mb-3">{{ $course->exists ? 'Ubah '.$course->name : 'Tambah mata kuliah' }}</h1>
<form method="POST" action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}" class="panel panel-body" style="max-width: 720px" novalidate>
    @csrf
    @if ($course->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-4">
            <label for="code" class="form-label">Kode</label>
            <input id="code" name="code" value="{{ old('code', $course->code) }}" class="form-control text-uppercase @error('code') is-invalid @enderror" required>
            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-8">
            <label for="name" class="form-label">Nama</label>
            <input id="name" name="name" value="{{ old('name', $course->name) }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label for="program_code" class="form-label">Prodi</label>
            <select id="program_code" name="program_code" class="form-select @error('program_code') is-invalid @enderror" aria-describedby="programHelp">
                <option value="">Mata kuliah bersama (semua prodi)</option>
                @foreach (\App\Support\Programs::all() as $code => $p)
                    <option value="{{ $code }}" @selected((string) old('program_code', $course->program_code) === (string) $code)>{{ $p['name'] }} ({{ $code }})</option>
                @endforeach
            </select>
            <div id="programHelp" class="form-text">Mata kuliah bersama muncul di katalog ketiga prodi.</div>
            @error('program_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-6 col-md-3">
            <label for="semester" class="form-label">Semester</label>
            <select id="semester" name="semester" class="form-select @error('semester') is-invalid @enderror">
                @foreach (range(1, 8) as $s)<option value="{{ $s }}" @selected((int) old('semester', $course->semester) === $s)>{{ $s }}</option>@endforeach
            </select>
            @error('semester')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-6 col-md-3">
            <label for="sks" class="form-label">SKS</label>
            <input id="sks" type="number" min="1" max="24" name="sks" value="{{ old('sks', $course->sks) }}" class="form-control @error('sks') is-invalid @enderror">
            @error('sks')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="is_elective" value="1" id="is_elective" @checked(old('is_elective', $course->is_elective))>
                <label class="form-check-label" for="is_elective">Mata kuliah pilihan</label>
            </div>
        </div>
        <div class="col-12">
            <label for="description" class="form-label">Deskripsi <span class="text-secondary fw-normal">(opsional)</span></label>
            <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $course->description) }}</textarea>
        </div>
    </div>
    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.courses.index') }}" class="btn btn-quiet">Batal</a>
    </div>
</form>
@endsection
