@extends('pdf.layout')
@section('period')Per {{ $generatedAt->translatedFormat('j F Y') }}@endsection
@section('body')
@php($byStatus = $requests->groupBy('status'))
<table class="summary"><tr>
    <td><div class="muted">Terbuka</div><div class="v">{{ $byStatus->get('open', collect())->count() }}</div></td>
    <td><div class="muted">Terpenuhi</div><div class="v">{{ $byStatus->get('fulfilled', collect())->count() }}</div></td>
    <td><div class="muted">Ditutup</div><div class="v">{{ $byStatus->get('closed', collect())->count() }}</div></td>
</tr></table>
<table class="data">
    <thead><tr><th>Permintaan</th><th>Mata kuliah</th><th>Pengaju</th><th class="r">Dukungan</th><th>Status</th><th>Dipenuhi dengan</th></tr></thead>
    <tbody>
        @forelse ($requests as $r)
            <tr>
                <td>{{ $r->title }}</td><td>{{ $r->course->code }} {{ $r->course->name }}</td><td>{{ $r->user->name }}</td>
                <td class="r">{{ $r->votes_count }}</td><td>{{ $r->status_label }}</td><td>{{ $r->fulfilledMaterial?->title ?? '–' }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">Belum ada permintaan.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
