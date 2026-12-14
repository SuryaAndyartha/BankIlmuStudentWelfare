@extends('pdf.layout')
@section('period'){{ $from->translatedFormat('j M Y') }} s.d. {{ $to->translatedFormat('j M Y') }}@endsection
@section('body')
<h2>Log moderasi ({{ $logs->count() }} tindakan)</h2>
<table class="data">
    <thead><tr><th style="width:13%">Waktu</th><th style="width:18%">Moderator</th><th style="width:14%">Tindakan</th><th>Keterangan</th></tr></thead>
    <tbody>
        @forelse ($logs as $log)
            <tr>
                <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $log->user?->name ?? 'Sistem' }}</td>
                <td>{{ ['material.approved' => 'Setujui', 'material.rejected' => 'Tolak', 'material.hidden' => 'Sembunyikan', 'material.unhidden' => 'Tampilkan', 'report.handled' => 'Tangani laporan'][$log->action] ?? $log->action }}</td>
                <td>{{ $log->description }}@if (! empty($log->properties['alasan'])) <span class="muted">({{ $log->properties['alasan'] }})</span>@endif</td>
            </tr>
        @empty
            <tr><td colspan="4" class="muted">Tidak ada tindakan moderasi pada periode ini.</td></tr>
        @endforelse
    </tbody>
</table>

<h2>Laporan materi yang ditangani ({{ $reports->count() }})</h2>
<table class="data">
    <thead><tr><th style="width:13%">Ditangani</th><th>Materi</th><th>Alasan</th><th>Pelapor</th><th>Hasil</th><th>Catatan</th></tr></thead>
    <tbody>
        @forelse ($reports as $r)
            <tr>
                <td>{{ $r->handled_at?->format('d/m/Y') }}</td>
                <td>{{ $r->material?->title }}<br><span class="muted">{{ $r->material?->course->code }}</span></td>
                <td>{{ $r->reason_label }}</td><td>{{ $r->reporter->name }}</td>
                <td>{{ $r->status_label }}<br><span class="muted">{{ $r->handler?->name }}</span></td>
                <td>{{ $r->resolution_note }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">Tidak ada laporan yang ditangani pada periode ini.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
