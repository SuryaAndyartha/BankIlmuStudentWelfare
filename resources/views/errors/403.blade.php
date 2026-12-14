@extends('layouts.app')
@section('title', 'Akses ditolak')
@section('content')
<div class="container-xl py-5" style="max-width: 640px">
    <h1 class="h2">Anda tidak punya akses ke halaman ini.</h1>
    <p class="text-secondary">{{ $exception->getMessage() ?: 'Halaman ini hanya untuk role tertentu, atau materi ini belum tayang.' }}</p>
    <a href="{{ route('materials.index') }}" class="btn btn-primary">Kembali ke katalog</a>
</div>
@endsection
