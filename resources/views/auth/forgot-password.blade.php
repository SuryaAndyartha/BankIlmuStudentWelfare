@extends('layouts.auth')
@section('title', 'Lupa password')

@section('content')
    <h2 class="mb-1">Lupa password</h2>
    <p class="text-secondary mb-4">Masukkan email akun Anda. Kami kirim link untuk membuat password baru.</p>

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf
        <div class="mb-4">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="form-control @error('email') is-invalid @enderror">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-primary w-100 py-2">Kirim link ganti password</button>
    </form>
    <p class="small mt-4 mb-0"><a href="{{ route('login') }}"><i class="bi bi-arrow-left"></i> Kembali ke halaman masuk</a></p>
@endsection
