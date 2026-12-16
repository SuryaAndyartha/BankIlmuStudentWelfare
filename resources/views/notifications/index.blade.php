@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<div class="container-xl" style="max-width: 860px" data-soft-region="notifications">
    <div class="page-head d-flex justify-content-between align-items-end gap-3">
        <div>
            <h1>Notifikasi</h1>
            <p>Kabar tentang materi Anda, permintaan, dan laporan.</p>
        </div>
        @if ($notifications->whereNull('read_at')->isNotEmpty())
            <form method="POST" action="{{ route('notifications.read-all') }}" data-soft-form data-sound="kertas">
                @csrf
                <button class="btn btn-quiet btn-sm">Tandai semua dibaca</button>
            </form>
        @endif
    </div>

    <div class="panel paper-stack notif-list">
        @forelse ($notifications as $n)
            <form method="POST" action="{{ route('notifications.open', $n) }}" class="notif-form">
                @csrf
                <button @class(['notif-item', 'is-unread' => ! $n->read_at])>
                    <i class="bi bi-{{ $n->icon }} fs-5 text-primary" aria-hidden="true"></i>
                    <span class="flex-grow-1 min-w-0">
                        <span class="d-block {{ $n->read_at ? '' : 'fw-semibold' }}">{{ $n->message }}</span>
                        <span class="small text-secondary">{{ $n->created_at->diffForHumans() }}</span>
                    </span>
                    @unless ($n->read_at)<span class="visually-hidden">Belum dibaca</span><span class="notif-badge">Baru</span>@endunless
                </button>
            </form>
        @empty
            <x-empty icon="bell" title="Belum ada notifikasi." />
        @endforelse
    </div>
    <div class="mt-3">{{ $notifications->links() }}</div>
</div>
@endsection
