@extends('layouts.app')
@section('title', $type->exists ? 'Ubah jenis materi' : 'Tambah jenis materi')
@section('staff', true)

@section('content')
<h1 class="h3 mb-3">{{ $type->exists ? 'Ubah '.$type->name : 'Tambah jenis materi' }}</h1>
<form method="POST" action="{{ $type->exists ? route('admin.types.update', $type) : route('admin.types.store') }}" class="panel panel-body" style="max-width: 620px" novalidate>
    @csrf
    @if ($type->exists) @method('PUT') @endif
    <div class="mb-3">
        <label for="name" class="form-label">Nama</label>
        <input id="name" name="name" value="{{ old('name', $type->name) }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <fieldset class="mb-3">
        <legend class="form-label">Ikon</legend>
        <div class="d-flex flex-wrap gap-2">
            @foreach ($icons as $icon)
                <input type="radio" class="btn-check" name="icon" id="icon-{{ $icon }}" value="{{ $icon }}" @checked(old('icon', $type->icon) === $icon)>
                <label class="btn btn-outline-primary" for="icon-{{ $icon }}" title="{{ $icon }}"><i class="bi bi-{{ $icon }}"></i><span class="visually-hidden">{{ $icon }}</span></label>
            @endforeach
        </div>
        @error('icon')<div class="text-danger small">{{ $message }}</div>@enderror
    </fieldset>
    <div class="mb-3">
        <label for="description" class="form-label">Keterangan</label>
        <input id="description" name="description" value="{{ old('description', $type->description) }}" class="form-control">
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.types.index') }}" class="btn btn-quiet">Batal</a>
    </div>
</form>
@endsection
