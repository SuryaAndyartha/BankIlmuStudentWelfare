@extends('layouts.app')
@section('title', 'Profil')

@section('content')
<div class="container-xl" style="max-width: 860px">
    <div class="page-head">
        <h1>Profil</h1>
        <p>Email terikat ke NRP, jadi tidak bisa diubah sendiri. Hubungi admin {{ config('bankilmu.organization') }} bila ada kesalahan data.</p>
    </div>

    @if (session('status') === 'profile-information-updated')
        <div class="alert alert-success">Nama disimpan.</div>
    @elseif (session('status') === 'password-updated')
        <div class="alert alert-success">Password diganti.</div>
    @endif

    <div class="panel paper-stack library-card mb-4">
        <div class="library-card-head">
            <span class="avatar avatar-lg" aria-hidden="true">{{ $user->initials() }}</span>
            <div class="min-w-0">
                <h2 class="h5 mb-0 text-truncate">{{ $user->name }}</h2>
                <div class="small text-secondary">
                    {{ $user->role->label }}@if ($user->nrp) &middot; <span class="tabular">{{ $user->nrp }}</span>@endif
                </div>
            </div>
            @if ($user->program_code)
                <span class="ink-stamp is-gold ms-auto d-none d-sm-inline-flex">{{ $user->program_code }}</span>
            @endif
        </div>
        <div class="panel-body">
            <dl class="meta-list mb-4">
                <dt>Email</dt><dd>{{ $user->email }}</dd>
                @if ($user->nrp)
                    <dt>NRP</dt><dd class="tabular">{{ $user->nrp }}</dd>
                    <dt>Prodi</dt><dd>{{ $user->programName() ?? '–' }} <span class="text-secondary fw-normal">({{ $user->program_code }})</span></dd>
                    <dt>Angkatan</dt><dd>{{ $user->angkatan }}@if ($semester), perkiraan semester {{ $semester }}@endif</dd>
                @endif
                <dt>Role</dt><dd>{{ $user->role->label }}</dd>
                @if ($user->isModerator())
                    <dt>Moderator</dt><dd class="fw-normal">{{ $user->moderatedCourses->pluck('name')->join(', ') ?: 'Belum ada mata kuliah' }}</dd>
                @endif
            </dl>
            <form method="POST" action="{{ route('user-profile-information.update') }}" class="row g-2 align-items-end pt-3 border-top" novalidate>
                @csrf @method('PUT')
                <div class="col-sm-8">
                    <label for="name" class="form-label">Nama lengkap</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name', 'updateProfileInformation') is-invalid @enderror">
                    @error('name', 'updateProfileInformation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-4"><button class="btn btn-primary w-100">Simpan nama</button></div>
            </form>
        </div>
    </div>

    <form method="POST" action="{{ route('profile.privacy') }}" class="panel taped mb-4" data-soft-form data-sound="bookmark">
        @csrf @method('PUT')
        <div class="panel-head"><h2>Privasi</h2></div>
        <div class="panel-body">
            <div class="form-check mb-2">
                <input type="hidden" name="anonymous_by_default" value="0">
                <input class="form-check-input" type="checkbox" name="anonymous_by_default" value="1" id="anonDefault" @checked($user->anonymous_by_default)>
                <label class="form-check-label" for="anonDefault">Unggahan, permintaan, dan ulasan baru otomatis anonim</label>
                <div class="form-text mt-0">Tetap bisa diubah per unggahan. Moderator mata kuliah dan admin selalu melihat nama asli.</div>
            </div>
            <div class="form-check mb-3">
                <input type="hidden" name="hide_from_leaderboard" value="0">
                <input class="form-check-input" type="checkbox" name="hide_from_leaderboard" value="1" id="hideBoard" @checked($user->hide_from_leaderboard)>
                <label class="form-check-label" for="hideBoard">Jangan tampilkan saya di papan kontributor</label>
                <div class="form-text mt-0">Sertifikat kontributor tetap bisa diterbitkan admin.</div>
            </div>
            <button class="btn btn-primary btn-sm">Simpan pengaturan</button>
        </div>
    </form>

    <form method="POST" action="{{ route('user-password.update') }}" class="panel paper-lined" novalidate>
        @csrf @method('PUT')
        <div class="panel-head"><h2>Ganti password</h2></div>
        <div class="panel-body row g-3">
            <div class="col-12 col-md-4">
                <label for="current_password" class="form-label">Password sekarang</label>
                <input id="current_password" type="password" name="current_password" autocomplete="current-password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror">
                @error('current_password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-4">
                <label for="password" class="form-label">Password baru</label>
                <input id="password" type="password" name="password" autocomplete="new-password" class="form-control @error('password', 'updatePassword') is-invalid @enderror">
                @error('password', 'updatePassword')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-4">
                <label for="password_confirmation" class="form-label">Ulangi password baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="form-control">
            </div>
            <div class="col-12"><button class="btn btn-primary">Ganti password</button></div>
        </div>
    </form>
</div>
@endsection
