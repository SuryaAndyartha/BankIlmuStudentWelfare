@extends('layouts.app')
@section('title', 'Log aktivitas')
@section('staff', true)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">Log aktivitas</h1>
        <p class="text-secondary small mb-0">Jejak tindakan penting: unggahan, moderasi, laporan, dan perubahan akun.</p>
    </div>
    <form method="GET">
        <label for="aksi" class="visually-hidden">Kelompok aksi</label>
        <select id="aksi" name="aksi" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua aktivitas</option>
            @foreach ($groups as $key => $label)<option value="{{ $key }}" @selected($action === $key)>{{ $label }}</option>@endforeach
        </select>
    </form>
</div>
<div class="panel">
    <div class="table-responsive">
        <table class="table table-dense">
            <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Keterangan</th><th>IP</th></tr></thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="text-nowrap tabular">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $log->user?->name ?? 'Sistem' }}</td>
                        <td><code class="small">{{ $log->action }}</code></td>
                        <td>
                            {{ $log->description }}
                            @if ($log->properties)
                                <div class="text-secondary">@foreach ($log->properties as $k => $v){{ str_replace('_', ' ', $k) }}: {{ is_scalar($v) ? $v : json_encode($v) }}@if (! $loop->last); @endif @endforeach</div>
                            @endif
                        </td>
                        <td class="text-secondary tabular">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5"><x-empty icon="clock-history" title="Belum ada aktivitas." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $logs->links() }}</div>
@endsection
