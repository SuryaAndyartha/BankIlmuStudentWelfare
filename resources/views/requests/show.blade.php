@extends('layouts.app')
@section('title', $req->title)

@section('content')
<div class="container-xl">
    <nav aria-label="breadcrumb" class="pt-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('requests.index') }}">Permintaan</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $req->course->name }}</li>
        </ol>
    </nav>

    <div class="page-head pt-3">
        <span data-soft-region="request-status">
            <span @class(['status-line mb-2', 'text-warning' => $req->status === 'open', 'text-success' => $req->status === 'fulfilled', 'text-secondary' => $req->status === 'closed'])>{{ $req->status_label }}</span>
        </span>
        <h1>{{ $req->title }}</h1>
        <p><strong class="text-body">{{ $req->course->code }}</strong> {{ $req->course->name }}@if ($req->type), {{ $req->type->name }}@endif. Diajukan <x-author :user="$req->user" :anonymous="$req->is_anonymous" :course="$req->course" />, {{ $req->created_at->translatedFormat('j F Y') }}.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-8" data-soft-region="request-main">
            @if ($req->description)
                <div class="panel panel-body paper-lined mb-4"><p class="mb-0">{{ $req->description }}</p></div>
            @endif

            @if ($req->status === 'fulfilled' && $req->fulfilledMaterial)
                <div class="panel panel-body paper-fulfilled paper-stack">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <h2 class="h6 text-success mb-0"><i class="bi bi-check2-circle me-1"></i>Sudah dipenuhi</h2>
                        <span class="ink-stamp"><i class="bi bi-patch-check" aria-hidden="true"></i>Terpenuhi</span>
                    </div>
                    <p class="mb-2">
                        <a href="{{ route('materials.show', $req->fulfilledMaterial) }}" class="fw-semibold">{{ $req->fulfilledMaterial->title }}</a>
                        <span class="text-secondary small">({{ $req->fulfilledMaterial->type->name }})</span>
                    </p>
                    <p class="small text-secondary mb-0">Ditautkan oleh {{ $req->fulfiller?->name ?? 'pengguna' }}, {{ $req->fulfilled_at?->diffForHumans() }}.</p>
                </div>
            @elseif ($req->status === 'open')
                <div class="panel paper-stack">
                    <div class="panel-head"><h2>Penuhi permintaan ini</h2></div>
                    <div class="panel-body">
                        <p class="small text-secondary">Punya materinya? Unggah dulu. Setelah disetujui moderator, kembali ke sini dan tautkan materinya.</p>
                        <a href="{{ route('materials.create', ['matkul' => $req->course_id, 'jenis' => $req->material_type_id]) }}" class="btn btn-gold btn-sm mb-3"><i class="bi bi-upload me-1"></i>Unggah materi untuk {{ $req->course->name }}</a>

                        @if ($candidates->isNotEmpty())
                            <form method="POST" action="{{ route('requests.fulfill', $req) }}" data-soft-form data-sound="berhasil" class="border-top pt-3" novalidate>
                                @csrf
                                <label for="material_id" class="form-label">Atau tautkan materi yang sudah tayang</label>
                                <div class="d-flex flex-column flex-sm-row gap-2">
                                    <select id="material_id" name="material_id" class="form-select form-select-sm @error('material_id') is-invalid @enderror">
                                        @foreach ($candidates as $m)
                                            <option value="{{ $m->id }}">{{ $m->title }} ({{ $m->type->name }}, {{ $m->academic_year }})</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-primary btn-sm text-nowrap">Tandai terpenuhi</button>
                                </div>
                                @error('material_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <aside class="col-lg-4">
            <div class="panel panel-body text-center taped vote-card" data-soft-region="vote">
                <div class="vote-big tabular">{{ $req->votes_count }}</div>
                <div class="small text-secondary mb-3">mahasiswa butuh materi ini</div>
                @can('vote', $req)
                    <form method="POST" action="{{ route('requests.vote', $req) }}" data-soft-form data-sound-instant="bookmark">
                        @csrf
                        <button @class(['btn w-100', 'btn-outline-primary' => $hasVoted, 'btn-primary' => ! $hasVoted])>
                            <i class="bi bi-hand-thumbs-up{{ $hasVoted ? '-fill' : '' }} me-1"></i>{{ $hasVoted ? 'Batalkan dukungan' : 'Saya juga butuh' }}
                        </button>
                    </form>
                @endcan
                @can('close', $req)
                    <form method="POST" action="{{ route('requests.close', $req) }}" class="mt-2" data-confirm="Tutup permintaan ini? Permintaan yang ditutup tidak bisa didukung lagi.">
                        @csrf
                        <button class="btn btn-link btn-sm text-secondary">Tutup permintaan</button>
                    </form>
                @endcan
            </div>
        </aside>
    </div>
</div>
@endsection
