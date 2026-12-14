@extends('layouts.app')
@section('title', 'Tidak ditemukan')
@section('content')
<div class="container-xl py-5" style="max-width: 640px">
    <h1 class="h2">Halaman atau materi tidak ditemukan.</h1>
    <p class="text-secondary">Mungkin materinya sudah dihapus, atau alamatnya salah ketik.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Ke halaman utama</a>
</div>
@endsection
