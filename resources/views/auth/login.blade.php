@extends('layouts.auth')
@section('title', 'Masuk')

@section('content')
    <h2 class="mb-1">Masuk ke Bank Ilmu</h2>
    <p class="text-secondary mb-4">Pakai email ITS yang Anda daftarkan.</p>

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="form-control @error('email') is-invalid @enderror" placeholder="NRP{{ '@'.config('bankilmu.email_domain') }}">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <div class="d-flex justify-content-between">
                <label for="password" class="form-label">Password</label>
                <a href="{{ route('password.request') }}" class="small">Lupa password?</a>
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="form-control @error('password') is-invalid @enderror">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
            <label class="form-check-label small" for="remember">Ingat saya di perangkat ini</label>
        </div>
        <button class="btn btn-primary w-100 py-2">Masuk</button>
    </form>

    <p class="small text-secondary mt-4 mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold">Daftar dengan email ITS</a></p>
@endsection
