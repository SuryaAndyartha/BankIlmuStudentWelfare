@extends('layouts.app')
@section('title', 'Kontributor')

@section('content')
<div class="container-xl" style="max-width: 900px">
    <div class="page-head d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <h1>Kontributor</h1>
            <p>Mahasiswa yang paling banyak membagikan materi. Diurutkan dari jumlah materi yang disetujui, lalu jumlah unduhan.</p>
        </div>
        <div class="btn-group btn-group-sm" role="group" aria-label="Periode">
            <a href="{{ route('leaderboard') }}" @class(['btn', 'btn-primary' => $period === 'tahun', 'btn-outline-primary' => $period !== 'tahun'])>Tahun ajaran {{ $year }}</a>
            <a href="{{ route('leaderboard', ['periode' => 'semua']) }}" @class(['btn', 'btn-primary' => $period === 'semua', 'btn-outline-primary' => $period !== 'semua'])>Sepanjang waktu</a>
        </div>
    </div>

    <div class="panel paper-stack ledger-panel">
        @if ($contributors->isEmpty())
            <x-empty icon="trophy" title="Belum ada kontributor di periode ini." />
        @else
            <table class="table mb-0 align-middle">
                <thead class="small"><tr><th class="ps-3">#</th><th>Nama</th><th class="text-end">Materi</th><th class="text-end pe-3">Diunduh</th></tr></thead>
                <tbody>
                    @foreach ($contributors as $i => $c)
                        <tr @class(['is-me' => $c->id === $me->id])>
                            <td class="ps-3">
                                <span @class(['rank-medallion', 'rank-'.($i + 1) => $i < 3])>{{ $i + 1 }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar">{{ $c->initials() }}</span>
                                    <span>
                                        <strong>{{ $c->name }}</strong>@if ($c->id === $me->id) <span class="small text-gold">(Anda)</span>@endif
                                        <span class="d-block small text-secondary">{{ $c->cohortLabel() ?? 'Pengurus' }}</span>
                                    </span>
                                </div>
                            </td>
                            <td class="text-end fw-bold serif tabular">{{ $c->approved_count }}</td>
                            <td class="text-end pe-3 tabular">{{ number_format((int) $c->downloads_sum, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    <p class="note-slip mt-3 mb-0"><i class="bi bi-award text-gold me-1" aria-hidden="true"></i>Kontributor dengan minimal {{ config('bankilmu.certificate_min_materials') }} materi yang disetujui bisa menerima sertifikat apresiasi dari {{ config('bankilmu.organization') }}. <a href="{{ route('certificates.mine') }}">Lihat sertifikat Anda</a>.</p>
</div>
@endsection
