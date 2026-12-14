@extends('layouts.app')
@section('title', 'Tempat sampah')
@section('staff', true)

@section('content')
<div class="mb-3">
    <h1 class="h3 mb-1">Tempat sampah</h1>
    <p class="text-secondary small mb-0">Materi yang dihapus pengunggah atau moderator. Pulihkan bila terhapus tidak sengaja. Hapus permanen juga menghapus berkasnya dari penyimpanan.</p>
</div>
<div class="panel">
    @if ($materials->isEmpty())
        <x-empty icon="trash3" title="Tempat sampah kosong." />
    @else
        <div class="table-responsive">
            <table class="table table-dense">
                <thead><tr><th>Materi</th><th>Mata kuliah</th><th>Pengunggah</th><th>Status terakhir</th><th>Dihapus</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    @foreach ($materials as $m)
                        <tr>
                            <td class="cell-title">{{ $m->title }}<div class="text-secondary fw-normal">{{ $m->type->name }}</div></td>
                            <td>{{ $m->course->code }}<br><span class="text-secondary">{{ $m->course->name }}</span></td>
                            <td>{{ $m->uploader->name }}</td>
                            <td><x-status :material="$m" /></td>
                            <td class="text-nowrap text-secondary">{{ $m->deleted_at->diffForHumans() }}</td>
                            <td class="text-end text-nowrap">
                                <form method="POST" action="{{ route('admin.trash.restore', $m->id) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-outline-primary btn-sm">Pulihkan</button>
                                </form>
                                <form method="POST" action="{{ route('admin.trash.destroy', $m->id) }}" class="d-inline" data-confirm="Hapus permanen &quot;{{ $m->title }}&quot; beserta berkasnya? Tindakan ini tidak bisa dibatalkan.">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm">Hapus permanen</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<div class="mt-3">{{ $materials->links() }}</div>
@endsection
