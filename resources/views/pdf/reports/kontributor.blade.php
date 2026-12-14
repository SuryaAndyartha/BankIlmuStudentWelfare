@extends('pdf.layout')
@section('period'){{ $from->translatedFormat('j M Y') }} s.d. {{ $to->translatedFormat('j M Y') }}@endsection
@section('body')
<table class="data">
    <thead><tr><th style="width:6%">#</th><th>Nama</th><th>NRP</th><th class="c">Prodi</th><th class="c">Angkatan</th><th class="r">Materi disetujui</th><th class="r">Total unduhan</th></tr></thead>
    <tbody>
        @forelse ($contributors as $i => $c)
            <tr>
                <td>{{ $i + 1 }}</td><td>{{ $c->name }}</td><td>{{ $c->nrp ?? '–' }}</td><td class="c">{{ \App\Support\Programs::short($c->program_code) ?? '–' }}</td><td class="c">{{ $c->angkatan ?? '–' }}</td>
                <td class="r">{{ $c->approved_count }}</td><td class="r">{{ number_format((int) $c->downloads_sum, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="muted">Tidak ada kontributor pada periode ini.</td></tr>
        @endforelse
    </tbody>
</table>
<p class="muted">Syarat sertifikat apresiasi: minimal {{ config('bankilmu.certificate_min_materials') }} materi disetujui.</p>
@endsection
