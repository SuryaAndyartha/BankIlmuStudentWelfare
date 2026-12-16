@extends('layouts.app')
@section('title', 'Materi saya')

@section('content')
<div class="container-xl">
    <div class="page-head d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <h1>Materi saya</h1>
            <p>Semua materi yang pernah Anda unggah, termasuk yang masih ditinjau.</p>
        </div>
        <a href="{{ route('materials.create') }}" class="btn btn-gold"><i class="bi bi-upload me-1"></i>Unggah materi</a>
    </div>

    <div class="stat-strip paper-ledger mb-4">
        <div class="stat"><div class="stat-value">{{ $counts['approved'] ?? 0 }}</div><div class="stat-label">Tayang di katalog</div></div>
        <div @class(['stat', 'is-alert' => ($counts['pending'] ?? 0) > 0])><div class="stat-value">{{ $counts['pending'] ?? 0 }}</div><div class="stat-label">Menunggu moderasi</div></div>
        <div class="stat"><div class="stat-value">{{ $counts['rejected'] ?? 0 }}</div><div class="stat-label">Ditolak</div></div>
        <div class="stat"><div class="stat-value">{{ number_format($totalDownloads, 0, ',', '.') }}</div><div class="stat-label">Total diunduh orang lain</div></div>
    </div>

    <ul class="nav nav-underline mb-3 small">
        <li class="nav-item"><a @class(['nav-link', 'active' => ! $status]) href="{{ route('materials.mine') }}">Semua</a></li>
        @foreach (\App\Models\Material::STATUSES as $key => $label)
            <li class="nav-item"><a @class(['nav-link', 'active' => $status === $key]) href="{{ route('materials.mine', ['status' => $key]) }}">{{ $label }} ({{ $counts[$key] ?? 0 }})</a></li>
        @endforeach
    </ul>

    <div class="panel paper-stack">
        @if ($materials->isEmpty())
            <x-empty icon="folder2-open" title="Belum ada materi di sini.">
                Punya catatan atau soal tahun lalu? <a href="{{ route('materials.create') }}">Unggah sekarang</a> dan bantu adik tingkat.
            </x-empty>
        @else
            <ul class="entry-list">
                @foreach ($materials as $material)
                    <x-entry :material="$material" :show-status="true" />
                    @if ($material->status === 'rejected' && $material->reject_reason)
                        <li class="reject-slip">
                            <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i><strong>Alasan ditolak:</strong> {{ $material->reject_reason }}
                            <a href="{{ route('materials.edit', $material) }}" class="ms-1 fw-semibold">Perbaiki</a>
                        </li>
                    @endif
                @endforeach
            </ul>
        @endif
    </div>
    <div class="mt-3">{{ $materials->links() }}</div>
</div>
@endsection
