@extends('layouts.app')
@section('title', 'Sertifikat')

@section('content')
<div class="container-xl" style="max-width: 860px">
    <div class="page-head">
        <h1>Sertifikat kontributor</h1>
        <p>{{ config('bankilmu.organization') }} menerbitkan sertifikat apresiasi tiap periode untuk kontributor dengan minimal {{ $minimum }} materi yang disetujui.</p>
    </div>

    <div class="panel panel-body taped mb-4">
        <div class="d-flex justify-content-between small mb-1">
            <span>Materi Anda yang disetujui</span>
            <strong class="tabular serif">{{ $approved }} dari {{ $minimum }}</strong>
        </div>
        <div class="progress" role="progressbar" aria-label="Progres syarat sertifikat" aria-valuenow="{{ min($approved, $minimum) }}" aria-valuemin="0" aria-valuemax="{{ $minimum }}" style="height: .5rem">
            <div class="progress-bar" style="width: {{ min(100, $approved / max(1, $minimum) * 100) }}%"></div>
        </div>
        <p class="small text-secondary mb-0 mt-2">
            @if ($approved >= $minimum)
                Anda memenuhi syarat untuk periode {{ $period }}. Sertifikat diterbitkan oleh admin {{ config('bankilmu.organization') }}.
            @else
                Butuh {{ $minimum - $approved }} materi lagi. <a href="{{ route('materials.create') }}">Unggah materi</a>.
            @endif
        </p>
    </div>

    @forelse ($certificates as $cert)
        <div class="cert-preview paper-stack position-relative d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div class="d-flex align-items-center gap-3">
                <span class="cert-seal" aria-hidden="true"><i class="bi bi-award"></i></span>
                <div>
                    <div class="small text-gold fw-semibold">No. {{ $cert->number }}</div>
                    <strong class="d-block serif">Kontributor Bank Ilmu periode {{ $cert->period }}</strong>
                    <span class="small text-secondary">{{ $cert->materials_count }} materi, {{ number_format($cert->downloads_count, 0, ',', '.') }} unduhan. Terbit {{ $cert->issued_at->translatedFormat('j F Y') }}.</span>
                </div>
            </div>
            <a href="{{ route('certificates.download', $cert) }}" class="btn btn-gold btn-sm" target="_blank"><i class="bi bi-file-earmark-pdf me-1"></i>Buka PDF</a>
        </div>
    @empty
        <div class="panel paper-stack"><x-empty icon="award" title="Belum ada sertifikat." /></div>
    @endforelse
</div>
@endsection
