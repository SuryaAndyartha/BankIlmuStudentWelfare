@extends('layouts.auth')
@section('title', 'Konfirmasi password')

@section('content')
    <h2 class="mb-2">Konfirmasi password</h2>
    <p class="text-secondary">Masukkan password Anda untuk melanjutkan.</p>
    <form method="POST" action="{{ route('password.confirm') }}" novalidate>
        @csrf
        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" required autofocus autocomplete="current-password"
                   class="form-control @error('password') is-invalid @enderror">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-primary w-100">Konfirmasi</button>
    </form>
@endsection
