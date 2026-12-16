@extends('layouts.app')
@section('title', 'Permintaan materi')

@section('content')
<div class="container-xl">
    <div class="page-head">
        <h1>Permintaan materi</h1>
        <p>Belum menemukan materi yang dicari? Ajukan permintaan. Dukung permintaan yang sama supaya kakak tingkat tahu mana yang paling dibutuhkan.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <ul class="nav nav-underline small">
                    @foreach (\App\Models\MaterialRequest::STATUSES as $key => $label)
                        <li class="nav-item">
                            <a @class(['nav-link', 'active' => $status === $key]) href="{{ route('requests.index', ['status' => $key] + request()->only('matkul', 'urut')) }}">{{ $label }} ({{ $counts[$key] ?? 0 }})</a>
                        </li>
                    @endforeach
                </ul>
                <form method="GET" class="d-flex gap-2">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <label for="fMatkul" class="visually-hidden">Mata kuliah</label>
                    <select id="fMatkul" name="matkul" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua mata kuliah</option>
                        @foreach ($courses as $c)
                            <option value="{{ $c->id }}" @selected((int) ($filters['matkul'] ?? 0) === $c->id)>Smt {{ $c->semester }}: {{ $c->name }}</option>
                        @endforeach
                    </select>
                    <label for="fUrut" class="visually-hidden">Urutkan</label>
                    <select id="fUrut" name="urut" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                        <option value="dukungan" @selected(($filters['urut'] ?? 'dukungan') === 'dukungan')>Dukungan terbanyak</option>
                        <option value="terbaru" @selected(($filters['urut'] ?? '') === 'terbaru')>Terbaru</option>
                    </select>
                </form>
            </div>

            <div class="panel paper-stack">
                @forelse ($requests as $req)
                    @php($hasVoted = in_array($req->id, $voted, true))
                    <article class="request-item">
                        <div @class(['vote-tally', 'is-voted' => $hasVoted])>
                            <div class="vote-num tabular">{{ $req->votes_count }}</div>
                            <div class="vote-lbl">dukungan</div>
                        </div>
                        <div class="min-w-0 flex-grow-1">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-1">
                                <h2 class="h6 mb-1"><a href="{{ route('requests.show', $req) }}" class="stretched-link">{{ $req->title }}</a></h2>
                                @if ($hasVoted)
                                    <span class="small text-gold text-nowrap"><i class="bi bi-hand-thumbs-up-fill"></i> Anda mendukung</span>
                                @endif
                            </div>
                            <div class="small text-secondary mb-1">
                                <strong class="text-body">{{ $req->course->code }}</strong> {{ $req->course->name }}
                                @if ($req->type) | {{ $req->type->name }}@endif
                                | <x-author :user="$req->user" :anonymous="$req->is_anonymous" :course="$req->course" />, {{ $req->created_at->diffForHumans() }}
                            </div>
                            @if ($req->description)<p class="small mb-0 text-truncate">{{ $req->description }}</p>@endif
                            @if ($req->status === 'fulfilled' && $req->fulfilledMaterial)
                                <p class="small mb-0 mt-1 text-success"><i class="bi bi-check2-circle"></i> Dipenuhi dengan "{{ $req->fulfilledMaterial->title }}"</p>
                            @endif
                        </div>
                    </article>
                @empty
                    <x-empty icon="inbox" title="Tidak ada permintaan {{ mb_strtolower(\App\Models\MaterialRequest::STATUSES[$status]) }}." />
                @endforelse
            </div>
            <div class="mt-3">{{ $requests->links() }}</div>
        </div>

        <aside class="col-lg-4">
            <form method="POST" action="{{ route('requests.store') }}" data-soft-form data-sound="pensil" data-soft-region="request-form" class="panel paper-lined taped" novalidate id="ajukan">
                @csrf
                <div class="panel-head"><h2>Ajukan permintaan</h2></div>
                <div class="panel-body">
                    <div class="mb-3">
                        <label for="rCourse" class="form-label">Mata kuliah</label>
                        <select id="rCourse" name="course_id" class="form-select form-select-sm @error('course_id', 'request') is-invalid @enderror">
                            <option value="">Pilih mata kuliah</option>
                            @foreach ($courses->groupBy('semester') as $sem => $list)
                                <optgroup label="Semester {{ $sem }}">
                                    @foreach ($list as $c)
                                        <option value="{{ $c->id }}" @selected((int) old('course_id') === $c->id)>{{ $c->name }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('course_id', 'request')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="rType" class="form-label">Jenis <span class="text-secondary fw-normal">(opsional)</span></label>
                        <select id="rType" name="material_type_id" class="form-select form-select-sm">
                            <option value="">Jenis apa saja</option>
                            @foreach ($types as $t)
                                <option value="{{ $t->id }}" @selected((int) old('material_type_id') === $t->id)>{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="rTitle" class="form-label">Materi yang dicari</label>
                        <input id="rTitle" name="title" value="{{ old('title') }}" class="form-control form-control-sm @error('title', 'request') is-invalid @enderror" placeholder="Contoh: Soal UTS Otomata 2025/2026">
                        @error('title', 'request')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="rDesc" class="form-label">Keterangan <span class="text-secondary fw-normal">(opsional)</span></label>
                        <textarea id="rDesc" name="description" rows="3" class="form-control form-control-sm" placeholder="Bab, pertemuan, atau dosen tertentu">{{ old('description') }}</textarea>
                    </div>
                    <x-anonymous-toggle id="requestAnon" class="small mb-3" label="Ajukan sebagai anonim" :checked="auth()->user()->anonymous_by_default" />
                    <button class="btn btn-primary btn-sm w-100">Terbitkan permintaan</button>
                </div>
            </form>
        </aside>
    </div>
</div>
@endsection
