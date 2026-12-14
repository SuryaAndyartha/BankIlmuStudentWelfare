@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<div class="container-xl" style="max-width: 860px">
    <div class="page-head d-flex justify-content-between align-items-end gap-3">
        <div>
            <h1>Notifikasi</h1>
            <p>Kabar tentang materi Anda, permintaan, dan laporan.</p>
        </div>
        @if ($notifications->whereNull('read_at')->isNotEmpty())
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button class="btn btn-quiet btn-sm">Tandai semua dibaca</button>
            </form>
        @endif
    </div>

    <div class="panel">
        @forelse ($notifications as $n)
            <form method="POST" action="{{ route('notifications.open', $n) }}" class="border-bottom">
                @csrf
                <button class="d-flex gap-3 w-100 text-start border-0 p-3 {{ $n->read_at ? 'bg-white' : 'bg-gold-soft' }}">
                    <i class="bi bi-{{ $n->icon }} fs-5 text-primary" aria-hidden="true"></i>
                    <span class="flex-grow-1 min-w-0">
                        <span class="d-block {{ $n->read_at ? '' : 'fw-semibold' }}">{{ $n->message }}</span>
                        <span class="small text-secondary">{{ $n->created_at->diffForHumans() }}</span>
                    </span>
                    @unless ($n->read_at)<span class="visually-hidden">Belum dibaca</span><span class="badge bg-warning text-dark align-self-start">Baru</span>@endunless
                </button>
            </form>
        @empty
            <x-empty icon="bell" title="Belum ada notifikasi." />
        @endforelse
    </div>
    <div class="mt-3">{{ $notifications->links() }}</div>
</div>
@endsection
