@extends('layouts.app')
@section('title', 'Laporan materi')
@section('staff', true)

@section('content')
<div class="mb-3">
    <h1 class="h3 mb-1">Laporan materi</h1>
    <p class="text-secondary small mb-0">Laporan dari mahasiswa tentang materi yang bermasalah. Sembunyikan materi bila laporannya benar, lalu minta pengunggah memperbaikinya.</p>
</div>

<div data-soft-region="moderation-reports">
<ul class="nav nav-underline small mb-3">
    <li class="nav-item"><a @class(['nav-link', 'active' => $tab === 'terbuka']) href="{{ route('moderation.reports') }}">Terbuka ({{ $openCount }})</a></li>
    <li class="nav-item"><a @class(['nav-link', 'active' => $tab === 'selesai']) href="{{ route('moderation.reports', ['tab' => 'selesai']) }}">Sudah ditangani</a></li>
</ul>

<div class="panel">
    @forelse ($reports as $report)
        @php($bag = 'report'.$report->id)
        <article class="p-3 border-bottom">
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-1">
                <div>
                    <span class="badge text-bg-warning me-1">{{ $report->reason_label }}</span>
                    <a href="{{ $report->material && ! $report->material->trashed() ? route('materials.show', $report->material) : '#' }}" class="fw-semibold">{{ $report->material?->title ?? 'Materi dihapus' }}</a>
                    @if ($report->material)<x-status :material="$report->material" class="ms-2" />@endif
                </div>
                <span class="small text-secondary">{{ $report->created_at->diffForHumans() }}</span>
            </div>
            <div class="small text-secondary mb-2">
                {{ $report->material?->course->code }} {{ $report->material?->course->name }} | pengunggah {{ $report->material?->uploader->name }} | dilaporkan {{ $report->reporter->name }}
            </div>
            @if ($report->details)<p class="small mb-2">"{{ $report->details }}"</p>@endif

            @if ($report->status === 'open')
                @can('handle', $report)
                    <form method="POST" action="{{ route('moderation.reports.handle', $report) }}" data-soft-form data-sound="kertas" class="row g-2 align-items-start" novalidate>
                        @csrf
                        <div class="col-md-3">
                            <label class="visually-hidden" for="act{{ $report->id }}">Tindakan</label>
                            <select id="act{{ $report->id }}" name="action" class="form-select form-select-sm">
                                <option value="hide">Sembunyikan materi</option>
                                <option value="resolve">Sudah diperbaiki, tetap tayang</option>
                                <option value="dismiss">Abaikan laporan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="visually-hidden" for="note{{ $report->id }}">Catatan untuk pelapor</label>
                            <input id="note{{ $report->id }}" name="resolution_note" value="{{ old('resolution_note') }}" class="form-control form-control-sm @if ($errors->$bag->any()) is-invalid @endif" placeholder="Catatan untuk pelapor">
                            @if ($errors->$bag->any())<div class="invalid-feedback">{{ $errors->$bag->first() }}</div>@endif
                        </div>
                        <div class="col-md-3"><button class="btn btn-primary btn-sm w-100">Simpan tindakan</button></div>
                    </form>
                @endcan
            @else
                <div class="small bg-navy-soft rounded px-2 py-1">
                    <strong>{{ $report->status_label }}</strong> oleh {{ $report->handler?->name }}, {{ $report->handled_at?->translatedFormat('j M Y H:i') }}: {{ $report->resolution_note }}
                </div>
            @endif
        </article>
    @empty
        <x-empty icon="flag" title="{{ $tab === 'terbuka' ? 'Tidak ada laporan terbuka.' : 'Belum ada laporan yang ditangani.' }}" />
    @endforelse
</div>
<div class="mt-3">{{ $reports->links() }}</div>
</div>
@endsection
