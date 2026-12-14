@extends('layouts.app')
@section('title', 'Jenis materi')
@section('staff', true)

@section('content')
<div class="d-flex justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">Jenis materi</h1>
        <p class="text-secondary small mb-0">Dipakai sebagai filter di katalog dan pilihan saat mengunggah.</p>
    </div>
    <a href="{{ route('admin.types.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
</div>
<div class="panel">
    <table class="table table-dense table-hover">
        <thead><tr><th style="width: 2.5rem"></th><th>Nama</th><th>Keterangan</th><th class="text-end">Materi</th><th></th></tr></thead>
        <tbody>
            @foreach ($types as $t)
                <tr>
                    <td><i class="bi bi-{{ $t->icon }} text-primary"></i></td>
                    <td class="fw-semibold">{{ $t->name }}</td>
                    <td class="text-secondary">{{ $t->description }}</td>
                    <td class="text-end tabular">{{ $t->materials_count }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.types.edit', $t) }}" class="btn btn-quiet btn-sm">Ubah</a>
                        @if ($t->materials_count === 0)
                            <form method="POST" action="{{ route('admin.types.destroy', $t) }}" class="d-inline" data-confirm="Hapus jenis {{ $t->name }}?">
                                @csrf @method('DELETE')
                                <button class="btn btn-quiet btn-sm text-danger">Hapus</button>
                            </form>
                        @else
                            <span class="d-inline-block text-secondary px-2" style="width: 4.2rem" title="Tidak bisa dihapus karena masih dipakai materi">dipakai</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
