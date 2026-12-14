@extends('layouts.app')
@section('title', 'Kelola '.$user->name)
@section('staff', true)

@php($assigned = old('courses', $user->moderatedCourses->pluck('id')->all()))

@section('content')
<a href="{{ route('admin.users.index') }}" class="small"><i class="bi bi-arrow-left"></i> Semua pengguna</a>
<div class="d-flex align-items-center gap-3 my-3">
    <span class="avatar" style="width:48px;height:48px;font-size:1rem">{{ $user->initials() }}</span>
    <div>
        <h1 class="h3 mb-0">{{ $user->name }}</h1>
        <div class="small text-secondary">{{ $user->email }}@if ($user->programName()) | {{ $user->programName() }}@endif @if ($user->angkatan) angkatan {{ $user->angkatan }}@endif | terdaftar {{ $user->created_at->translatedFormat('j F Y') }}</div>
    </div>
</div>

<div class="stat-strip stat-strip-3 mb-4" style="max-width: 640px">
    <div class="stat"><div class="stat-value">{{ $stats['materials'] }}</div><div class="stat-label">Materi diunggah</div></div>
    <div class="stat"><div class="stat-value">{{ number_format($stats['downloads'], 0, ',', '.') }}</div><div class="stat-label">Diunduh</div></div>
    <div class="stat"><div class="stat-value">{{ $stats['reviews'] }}</div><div class="stat-label">Ulasan ditulis</div></div>
</div>

<form method="POST" action="{{ route('admin.users.update', $user) }}" class="panel" novalidate>
    @csrf @method('PUT')
    <div class="panel-body">
        <div class="row g-3 mb-3" style="max-width: 640px">
            <div class="col-md-6">
                <label for="role_id" class="form-label">Role</label>
                <select id="role_id" name="role_id" class="form-select @error('role_id') is-invalid @enderror">
                    @foreach ($roles as $r)<option value="{{ $r->id }}" @selected((int) old('role_id', $user->role_id) === $r->id)>{{ $r->label }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="status" class="form-label">Status akun</label>
                <select id="status" name="status" class="form-select">
                    <option value="active" @selected(old('status', $user->status) === 'active')>Aktif</option>
                    <option value="suspended" @selected(old('status', $user->status) === 'suspended')>Ditangguhkan (tidak bisa masuk)</option>
                </select>
            </div>
        </div>

        <fieldset>
            <legend class="form-label">Mata kuliah yang dimoderasi</legend>
            <p class="form-text mt-0">Hanya berlaku bila role-nya Moderator. Moderator hanya bisa menyetujui, menolak, dan menangani laporan materi di mata kuliah ini.</p>
            <div class="row g-3">
                @foreach ($courses as $sem => $list)
                    <div class="col-sm-6 col-xl-3">
                        <div class="fw-semibold small mb-1">Semester {{ $sem }}</div>
                        @foreach ($list as $c)
                            <div class="form-check small">
                                <input class="form-check-input" type="checkbox" name="courses[]" value="{{ $c->id }}" id="c{{ $c->id }}" @checked(in_array($c->id, array_map('intval', $assigned), true))>
                                <label class="form-check-label" for="c{{ $c->id }}">{{ $c->name }} <span class="text-secondary">{{ $c->programShort() }}</span></label>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </fieldset>
    </div>
    <div class="panel-body border-top d-flex gap-2">
        <button class="btn btn-primary">Simpan perubahan</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-quiet">Batal</a>
    </div>
</form>
@endsection
