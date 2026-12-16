@extends('layouts.app')
@section('title', 'Tersimpan')

@section('content')
<div class="container-xl">
    <div class="page-head">
        <h1>Tersimpan</h1>
        <p>Materi yang Anda simpan untuk dibuka lagi nanti.</p>
    </div>
    <div class="panel paper-stack bookmark-folio">
        <span class="folio-ribbon" aria-hidden="true"></span>
        @if ($materials->isEmpty())
            <x-empty icon="bookmark" title="Belum ada materi tersimpan.">
                Tekan tombol Simpan di halaman materi. <a href="{{ route('materials.index') }}">Buka katalog</a>
            </x-empty>
        @else
            <ul class="entry-list">
                @foreach ($materials as $material)
                    <x-entry :material="$material" :show-status="! $material->isApproved()" />
                @endforeach
            </ul>
        @endif
    </div>
    <div class="mt-3">{{ $materials->links() }}</div>
</div>
@endsection
