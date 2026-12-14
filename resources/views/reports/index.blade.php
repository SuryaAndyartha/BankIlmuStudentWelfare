@extends('layouts.app')
@section('title', 'Laporan PDF')
@section('staff', true)

@php
    $desc = [
        'materi' => 'Jumlah materi per mata kuliah dan status moderasinya, dikelompokkan per semester.',
        'unduhan' => 'Unduhan per bulan dan materi yang paling banyak diunduh dalam rentang tanggal.',
        'kontributor' => 'Pengunggah dengan materi disetujui terbanyak dalam rentang tanggal.',
        'permintaan' => 'Semua permintaan materi beserta statusnya, diurutkan dari dukungan terbanyak.',
        'moderasi' => 'Riwayat persetujuan, penolakan, dan laporan materi yang ditangani.',
    ];
    $needsRange = ['unduhan', 'kontributor', 'moderasi'];
@endphp

@section('content')
<div class="mb-3">
    <h1 class="h3 mb-1">Laporan PDF</h1>
    <p class="text-secondary small mb-0">{{ $scopeNote }} Laporan terbuka di tab baru dan bisa dicetak atau diunduh.</p>
</div>

<div class="panel">
    @foreach ($titles as $type => $title)
        <form method="GET" action="{{ route('reports.show', $type) }}" target="_blank" class="p-3 border-bottom row g-2 align-items-end">
            <div class="col-lg-5">
                <h2 class="h6 mb-1">{{ $title }}</h2>
                <p class="small text-secondary mb-0">{{ $desc[$type] }}</p>
            </div>
            <div class="col-lg-5">
                @if ($type === 'materi')
                    <label for="s-{{ $type }}" class="form-label small mb-1">Semester</label>
                    <select id="s-{{ $type }}" name="semester" class="form-select form-select-sm">
                        <option value="">Semua semester</option>
                        @foreach (range(1, 8) as $s)<option value="{{ $s }}">Semester {{ $s }}</option>@endforeach
                    </select>
                @elseif (in_array($type, $needsRange, true))
                    <div class="row g-2">
                        <div class="col-6">
                            <label for="d-{{ $type }}" class="form-label small mb-1">Dari</label>
                            <input id="d-{{ $type }}" type="date" name="dari" value="{{ $defaultFrom }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label for="t-{{ $type }}" class="form-label small mb-1">Sampai</label>
                            <input id="t-{{ $type }}" type="date" name="sampai" value="{{ $defaultTo }}" class="form-control form-control-sm">
                        </div>
                    </div>
                @endif
            </div>
            <div class="col-lg-2">
                <button class="btn btn-primary btn-sm w-100"><i class="bi bi-file-earmark-pdf me-1"></i>Buat PDF</button>
            </div>
        </form>
    @endforeach
</div>
<p class="small text-secondary mt-3">Sertifikat kontributor diterbitkan dari menu <a href="{{ auth()->user()->isAdmin() ? route('admin.certificates.index') : route('leaderboard') }}">{{ auth()->user()->isAdmin() ? 'Sertifikat' : 'Kontributor' }}</a>.</p>
@endsection
