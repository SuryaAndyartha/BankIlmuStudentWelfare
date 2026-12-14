@extends('layouts.auth')
@section('title', 'Verifikasi email')

@section('content')
    <h2 class="mb-2">Cek email ITS Anda</h2>
    <p class="text-secondary">Kami mengirim link verifikasi ke <strong>{{ auth()->user()->email }}</strong>. Buka link itu untuk mulai memakai Bank Ilmu.</p>

    @if (session('status') === 'verification-link-sent')
        <div class="alert alert-success small">Link verifikasi baru sudah dikirim.</div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
        @csrf
        <button class="btn btn-primary w-100">Kirim ulang link verifikasi</button>
    </form>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-link px-0">Keluar</button>
    </form>
@endsection
