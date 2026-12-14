@extends('pdf.layout')
@section('period'){{ $from->translatedFormat('j M Y') }} s.d. {{ $to->translatedFormat('j M Y') }}@endsection
@section('body')
<table class="summary"><tr>
    <td><div class="muted">Total unduhan</div><div class="v">{{ number_format($total, 0, ',', '.') }}</div></td>
    <td><div class="muted">Pengguna unik</div><div class="v">{{ $uniqueUsers }}</div></td>
    <td><div class="muted">Rata-rata per bulan</div><div class="v">{{ $perMonth->count() ? number_format($total / $perMonth->count(), 0, ',', '.') : 0 }}</div></td>
</tr></table>

<h2>Unduhan per bulan</h2>
@php($max = max(1, (int) $perMonth->max()))
<table class="data">
    <thead><tr><th style="width:20%">Bulan</th><th>Grafik</th><th class="r" style="width:15%">Unduhan</th></tr></thead>
    <tbody>
        @forelse ($perMonth as $ym => $count)
            <tr>
                <td>{{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $ym)->translatedFormat('F Y') }}</td>
                <td><div class="bar" style="width: {{ round($count / $max * 100) }}%"></div></td>
                <td class="r">{{ number_format($count, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="muted">Tidak ada unduhan pada periode ini.</td></tr>
        @endforelse
    </tbody>
</table>

<h2>Materi paling banyak diunduh</h2>
<table class="data">
    <thead><tr><th style="width:5%">#</th><th>Materi</th><th>Mata kuliah</th><th class="r">Unduhan periode ini</th></tr></thead>
    <tbody>
        @foreach ($topMaterials as $i => $m)
            <tr><td>{{ $i + 1 }}</td><td>{{ $m->title }}</td><td>{{ $m->course->code }} {{ $m->course->name }}</td><td class="r">{{ $m->period_downloads }}</td></tr>
        @endforeach
    </tbody>
</table>
@endsection
