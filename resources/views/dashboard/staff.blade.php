@extends('layouts.app')
@section('title', 'Dasbor')
@section('staff', true)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">Dasbor {{ $user->isAdmin() ? config('bankilmu.organization') : 'moderator' }}</h1>
        <p class="text-secondary small mb-0">{{ $user->isAdmin() ? 'Semua mata kuliah.' : 'Data untuk mata kuliah yang Anda moderasi.' }} Diperbarui {{ now()->translatedFormat('j F Y, H:i') }}.</p>
    </div>
    <a href="{{ route('reports.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-file-earmark-pdf me-1"></i>Laporan PDF</a>
</div>

<div @class(["stat-strip mb-4", "stat-strip-6" => $user->isAdmin(), "stat-strip-3" => ! $user->isAdmin()])>
    <div class="stat"><div class="stat-value">{{ number_format($stats['approved'], 0, ',', '.') }}</div><div class="stat-label">Materi tayang</div></div>
    <a href="{{ route('moderation.queue') }}" @class(['stat text-decoration-none', 'is-alert' => $stats['pending'] > 0])><div class="stat-value">{{ $stats['pending'] }}</div><div class="stat-label">Menunggu moderasi</div></a>
    <a href="{{ route('moderation.reports') }}" @class(['stat text-decoration-none', 'is-alert' => $stats['reports'] > 0])><div class="stat-value">{{ $stats['reports'] }}</div><div class="stat-label">Laporan terbuka</div></a>
    <div class="stat"><div class="stat-value">{{ number_format($stats['downloadsMonth'], 0, ',', '.') }}</div><div class="stat-label">Unduhan bulan ini</div></div>
    <div class="stat"><div class="stat-value">{{ $stats['requests'] }}</div><div class="stat-label">Permintaan terbuka</div></div>
    @if ($user->isAdmin())
        <div class="stat"><div class="stat-value">{{ $stats['students'] }}</div><div class="stat-label">Akun mahasiswa</div></div>
    @endif
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="panel h-100">
            <div class="panel-head"><h2>Unduhan per bulan</h2><span class="small text-secondary">12 bulan terakhir</span></div>
            <div class="panel-body"><div class="chart-box">
                <canvas data-chart='@json(['type' => 'line', 'label' => 'Unduhan'] + $charts['downloads'])' aria-label="Grafik unduhan per bulan" role="img"></canvas>
            </div></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel h-100">
            <div class="panel-head"><h2>Status moderasi</h2></div>
            <div class="panel-body"><div class="chart-box">
                <canvas data-chart='@json(['type' => 'doughnut'] + $charts['status'])' aria-label="Grafik status moderasi" role="img"></canvas>
            </div></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="panel h-100">
            <div class="panel-head"><h2>Materi tayang per semester</h2></div>
            <div class="panel-body"><div class="chart-box">
                <canvas data-chart='@json(['type' => 'bar', 'label' => 'Materi'] + $charts['semester'])' aria-label="Grafik materi per semester" role="img"></canvas>
            </div></div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="panel-head">
                <h2>Antrean terlama</h2>
                <a href="{{ route('moderation.queue') }}" class="small">Buka antrean</a>
            </div>
            @if ($pendingList->isEmpty())
                <x-empty icon="check2-all" title="Antrean kosong." class="py-4" />
            @else
                <table class="table table-dense mb-0">
                    <tbody>
                        @foreach ($pendingList as $m)
                            <tr>
                                <td><a href="{{ route('materials.show', $m) }}" class="cell-title">{{ $m->title }}</a><div class="text-secondary">{{ $m->course->code }} | {{ $m->uploader->name }}</div></td>
                                <td class="text-end text-nowrap text-secondary">{{ $m->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>

<div class="row g-3 mt-0">
    <div class="col-lg-5">
        <div class="panel h-100">
            <div class="panel-head"><h2>Mata kuliah paling banyak diunduh</h2></div>
            <table class="table table-dense mb-0">
                <tbody>
                    @foreach ($topCourses as $c)
                        <tr><td><strong>{{ $c->code }}</strong> {{ $c->name }}</td><td class="text-end tabular">{{ number_format((int) $c->downloads, 0, ',', '.') }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="panel-head"><h2>Aktivitas terbaru</h2>@can('admin')<a href="{{ route('admin.logs') }}" class="small">Semua log</a>@endcan</div>
            <ul class="list-unstyled mb-0 small">
                @foreach ($activity as $log)
                    <li class="px-3 py-2 border-bottom d-flex gap-2">
                        <span class="text-secondary text-nowrap tabular">{{ $log->created_at->format('d/m H:i') }}</span>
                        <span><strong>{{ $log->user?->name ?? 'Sistem' }}</strong> {{ \Illuminate\Support\Str::lcfirst($log->description) }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
