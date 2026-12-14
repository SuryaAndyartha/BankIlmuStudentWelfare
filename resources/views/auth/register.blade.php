@extends('layouts.auth')
@section('title', 'Daftar')

@section('content')
    <h2 class="mb-1">Daftar akun mahasiswa</h2>
    <p class="text-secondary mb-4">Khusus anggota {{ config('bankilmu.himpunan') }}: mahasiswa {{ \App\Support\Programs::sentence() }} dengan NRP berawalan {{ \App\Support\Programs::codeSentence() }}.</p>

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email ITS</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="NRP{{ '@'.config('bankilmu.email_domain') }}" aria-describedby="emailHelp">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div id="emailHelp" class="form-text">NRP 10 digit: kode prodi, angkatan, lalu nomor urut. Contoh 5053240999.</div>
            @enderror
        </div>
        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                       class="form-control @error('password') is-invalid @enderror" aria-describedby="pwHelp">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-6">
                <label for="password_confirmation" class="form-label">Ulangi password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control">
            </div>
            <div id="pwHelp" class="form-text mt-1">Minimal 8 karakter.</div>
        </div>
        <button class="btn btn-primary w-100 py-2">Buat akun</button>
    </form>

    <p class="small text-secondary mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold">Masuk</a></p>
@endsection
