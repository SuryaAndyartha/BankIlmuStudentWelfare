@extends('layouts.app')
@section('title', 'Sertifikat kontributor')
@section('staff', true)

@section('content')
<div class="mb-3">
    <h1 class="h3 mb-1">Sertifikat kontributor</h1>
    <p class="text-secondary small mb-0">Periode berjalan: <strong>{{ $period }}</strong>. Kandidat adalah pengguna dengan minimal {{ $minimum }} materi yang disetujui.</p>
</div>

<div class="panel mb-4">
    <div class="panel-head"><h2>Kandidat periode ini</h2><span class="small text-secondary">{{ $candidates->count() }} orang</span></div>
    <div class="table-responsive">
        <table class="table table-dense">
            <thead><tr><th>Nama</th><th>NRP</th><th class="text-end">Materi disetujui</th><th class="text-end">Diunduh</th><th class="text-end">Sertifikat</th></tr></thead>
            <tbody>
                @forelse ($candidates as $c)
                    <tr>
                        <td class="fw-semibold">{{ $c->name }}</td>
                        <td class="tabular">{{ $c->nrp ?? '–' }}</td>
                        <td class="text-end tabular">{{ $c->approved_count }}</td>
                        <td class="text-end tabular">{{ number_format((int) $c->downloads_sum, 0, ',', '.') }}</td>
                        <td class="text-end">
                            @if (in_array($c->id, $issued, true))
                                <span class="text-success small"><i class="bi bi-check2"></i> Sudah terbit</span>
                            @else
                                <form method="POST" action="{{ route('admin.certificates.issue') }}" data-confirm="Terbitkan sertifikat untuk {{ $c->name }}?">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $c->id }}">
                                    <button class="btn btn-gold btn-sm">Terbitkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5"><x-empty icon="award" title="Belum ada kontributor yang memenuhi syarat." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><h2>Sertifikat yang sudah terbit</h2></div>
    <div class="table-responsive">
        <table class="table table-dense">
            <thead><tr><th>Nomor</th><th>Penerima</th><th>Periode</th><th class="text-end">Materi</th><th>Terbit</th><th></th></tr></thead>
            <tbody>
                @forelse ($certificates as $cert)
                    <tr>
                        <td class="tabular fw-semibold">{{ $cert->number }}</td>
                        <td>{{ $cert->user->name }}</td>
                        <td>{{ $cert->period }}</td>
                        <td class="text-end tabular">{{ $cert->materials_count }}</td>
                        <td class="text-secondary">{{ $cert->issued_at->translatedFormat('j M Y') }}</td>
                        <td class="text-end"><a href="{{ route('certificates.download', $cert) }}" class="btn btn-quiet btn-sm" target="_blank">PDF</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty icon="award" title="Belum ada sertifikat." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $certificates->links() }}</div>
@endsection
