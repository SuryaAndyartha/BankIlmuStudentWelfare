@extends('pdf.layout')
@section('period'){{ ! empty($filters['semester']) ? 'Semester '.$filters['semester'] : 'Semua semester' }}@endsection
@section('body')
@php($grand = ['a' => 0, 'p' => 0, 'r' => 0, 'h' => 0, 'd' => 0])
@forelse ($courses as $semester => $list)
    <h2>Semester {{ $semester }}</h2>
    <table class="data" style="table-layout: fixed">
        <thead><tr><th style="width:12%">Kode</th><th style="width:29%">Mata kuliah</th><th style="width:9%">Prodi</th><th class="c" style="width:5%">SKS</th><th class="r" style="width:9%">Tayang</th><th class="r" style="width:9%">Pending</th><th class="r" style="width:8%">Ditolak</th><th class="r" style="width:9%">Sembunyi</th><th class="r" style="width:10%">Unduhan</th></tr></thead>
        <tbody>
            @foreach ($list as $c)
                @php($grand['a'] += $c->approved_count) @php($grand['p'] += $c->pending_count) @php($grand['r'] += $c->rejected_count) @php($grand['h'] += $c->hidden_count) @php($grand['d'] += (int) $c->downloads_sum)
                <tr>
                    <td>{{ $c->code }}</td><td>{{ $c->name }}</td><td>{{ $c->programShort() }}</td><td class="c">{{ $c->sks }}</td>
                    <td class="r">{{ $c->approved_count }}</td><td class="r">{{ $c->pending_count }}</td><td class="r">{{ $c->rejected_count }}</td><td class="r">{{ $c->hidden_count }}</td>
                    <td class="r">{{ number_format((int) $c->downloads_sum, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@empty
    <p class="muted">Tidak ada data.</p>
@endforelse
<table class="data"><tbody><tr class="total">
    <td>Total</td><td class="r">Tayang {{ $grand['a'] }}</td><td class="r">Pending {{ $grand['p'] }}</td><td class="r">Ditolak {{ $grand['r'] }}</td><td class="r">Disembunyikan {{ $grand['h'] }}</td><td class="r">Unduhan {{ number_format($grand['d'], 0, ',', '.') }}</td>
</tr></tbody></table>
@endsection
