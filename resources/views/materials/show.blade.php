@extends('layouts.app')
@section('title', $material->title)

@php
    $user = auth()->user();
    $canModerate = $user->can('moderate', $material);
@endphp

@section('content')
<div class="container-xl">
    <nav aria-label="breadcrumb" class="pt-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('materials.index') }}">Katalog</a></li>
            <li class="breadcrumb-item"><a href="{{ route('materials.index', ['semester' => $material->course->semester]) }}">Semester {{ $material->course->semester }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('materials.index', ['matkul' => $material->course_id]) }}">{{ $material->course->name }}</a></li>
        </ol>
    </nav>

    <header class="page-head pt-3">
        <div class="d-flex flex-wrap gap-2 mb-2" data-soft-region="material-head-status">
            <span class="type-tag"><i class="bi bi-{{ $material->type->icon }}" aria-hidden="true"></i>{{ $material->type->name }}</span>
            <span class="year-tag">{{ $material->academic_year }}</span>
            @unless ($material->isApproved())<x-status :material="$material" />@endunless
        </div>
        <h1>{{ $material->title }}</h1>
        <p><strong class="text-body">{{ $material->course->code }}</strong> {{ $material->course->name }}, semester {{ $material->course->semester }}, {{ $material->course->sks }} SKS
            <span @class(['program-tag ms-1', 'is-shared' => $material->course->isShared()]) title="{{ $material->course->programName() }}">{{ $material->course->programShort() }}</span></p>
    </header>

    @if ($file)
        {{-- Di layar kecil, tombol unduh tampil sebelum pratinjau. --}}
        <a href="{{ route('materials.download', $material) }}" class="btn btn-gold w-100 mb-3 d-lg-none" @if ($file->isExternal()) target="_blank" rel="noopener" @endif>
            <i class="bi bi-{{ $file->isExternal() ? 'box-arrow-up-right' : 'download' }} me-1" aria-hidden="true"></i>
            {{ $file->isExternal() ? 'Buka link Drive' : 'Unduh ('.$file->humanSize().')' }}
        </a>
    @endif

    <div data-soft-region="material-status">
    @if ($material->status === 'rejected' && $material->reject_reason)
        <div class="alert alert-danger d-flex gap-2"><i class="bi bi-x-circle"></i>
            <div><strong>Ditolak moderator.</strong> {{ $material->reject_reason }}
                @can('update', $material)<a href="{{ route('materials.edit', $material) }}" class="alert-link">Perbaiki dan ajukan ulang</a>.@endcan
            </div>
        </div>
    @elseif ($material->isPending())
        <div class="alert alert-warning d-flex gap-2"><i class="bi bi-hourglass-split"></i>
            <div>Materi ini menunggu moderasi dan belum tampil di katalog.</div></div>
    @elseif ($material->status === 'hidden')
        <div class="alert alert-secondary d-flex gap-2"><i class="bi bi-eye-slash"></i>
            <div>Materi ini disembunyikan sementara dari katalog.</div></div>
    @endif
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            @if ($file?->isPdf())
                <div class="pdf-viewer" data-pdf-viewer data-src="{{ route('materials.preview', $material) }}">
                    <div class="pdf-toolbar">
                        <i class="bi bi-file-earmark-pdf text-danger" aria-hidden="true"></i>
                        <span data-pdf-status>Memuat pratinjau…</span>
                        <div class="ms-auto btn-group btn-group-sm" role="group" aria-label="Perbesar atau perkecil">
                            <button type="button" class="btn btn-quiet" data-pdf-zoom="out" aria-label="Perkecil"><i class="bi bi-dash-lg"></i></button>
                            <button type="button" class="btn btn-quiet tabular" data-pdf-zoom="fit" data-pdf-zoom-label>100%</button>
                            <button type="button" class="btn btn-quiet" data-pdf-zoom="in" aria-label="Perbesar"><i class="bi bi-plus-lg"></i></button>
                        </div>
                    </div>
                    <div class="pdf-pages" data-pdf-pages tabindex="0" aria-label="Pratinjau dokumen"></div>
                </div>
            @elseif ($file?->isExternal())
                <div class="panel panel-body d-flex flex-column flex-sm-row gap-3 align-items-sm-center">
                    <i class="bi bi-google fs-2 text-primary" aria-hidden="true"></i>
                    <div class="flex-grow-1">
                        <strong class="d-block">Disimpan di Google Drive</strong>
                        <span class="small text-secondary">Berkasnya terlalu besar untuk diunggah langsung, jadi dibagikan lewat link. Akses link diatur oleh pemilik Drive.</span>
                    </div>
                    <a href="{{ route('materials.download', $material) }}" class="btn btn-primary" target="_blank" rel="noopener">Buka di Google Drive</a>
                </div>
            @elseif ($file)
                <div class="panel panel-body d-flex flex-column flex-sm-row gap-3 align-items-sm-center">
                    <div class="entry-icon"><i class="bi bi-file-earmark"></i><span class="ext">{{ strtoupper($file->extension()) }}</span></div>
                    <div class="flex-grow-1">
                        <strong class="d-block text-break">{{ $file->original_name }}</strong>
                        <span class="small text-secondary">Pratinjau hanya tersedia untuk PDF. Unduh untuk membuka berkas ini.</span>
                    </div>
                </div>
            @endif

            @if ($material->description)
                <section class="mt-4">
                    <h2 class="h5">Tentang materi ini</h2>
                    <p class="mb-0" style="max-width: 70ch">{{ $material->description }}</p>
                </section>
            @endif

            <section class="mt-4" id="ulasan" aria-labelledby="judulUlasan" data-soft-region="ulasan">
                <div class="d-flex align-items-baseline justify-content-between mb-2">
                    <h2 class="h5 mb-0" id="judulUlasan">Ulasan</h2>
                    <x-stars :value="$material->reviews_avg_rating" :count="$material->reviews_count" />
                </div>

                @can('review', $material)
                    <form method="POST" action="{{ route('reviews.store', $material) }}" data-soft-form data-sound="pensil" class="panel panel-body mb-3" novalidate>
                        @csrf
                        <fieldset class="mb-2" data-rating-input>
                            <legend class="form-label mb-1">{{ $myReview ? 'Ubah ulasan Anda' : 'Seberapa membantu materi ini?' }}</legend>
                            <div class="d-flex align-items-center gap-3">
                                <div class="star-input">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <input type="radio" name="rating" id="rating{{ $i }}" value="{{ $i }}" @checked((int) old('rating', $myReview?->rating) === $i)>
                                        <label for="rating{{ $i }}" title="{{ $i }} bintang"><i class="bi bi-star-fill"></i><span class="visually-hidden">{{ $i }} bintang</span></label>
                                    @endfor
                                </div>
                                <span class="small text-secondary" data-rating-label></span>
                            </div>
                            @error('rating')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </fieldset>
                        <label for="comment" class="visually-hidden">Komentar</label>
                        <textarea id="comment" name="comment" rows="2" class="form-control mb-2 @error('comment') is-invalid @enderror" placeholder="Komentar (opsional): bagian mana yang paling membantu?">{{ old('comment', $myReview?->comment) }}</textarea>
                        <x-anonymous-toggle id="reviewAnon" class="small mb-2" label="Ulas sebagai anonim" :checked="$myReview?->is_anonymous ?? auth()->user()->anonymous_by_default" />
                        <div><button class="btn btn-primary btn-sm">{{ $myReview ? 'Simpan perubahan' : 'Kirim ulasan' }}</button></div>
                    </form>
                @endcan

                <div class="panel px-3">
                    @forelse ($reviews as $review)
                        <article class="review">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="avatar">@if (\App\Support\Identity::visibleTo(auth()->user(), $review->user, $review->is_anonymous, $material->course)){{ $review->user->initials() }}@else<i class="bi bi-incognito" aria-hidden="true"></i>@endif</span>
                                <div class="small">
                                    <x-author :user="$review->user" :anonymous="$review->is_anonymous" :course="$material->course" class="fw-bold" />
                                    <span class="text-secondary">| {{ $review->created_at->diffForHumans() }}</span>
                                </div>
                                <x-stars :value="$review->rating" class="ms-auto small" />
                            </div>
                            @if ($review->comment)<p class="mb-0 small ps-5">{{ $review->comment }}</p>@endif
                            @can('delete', $review)
                                <form method="POST" action="{{ route('reviews.destroy', $review) }}" class="ps-5" data-confirm="Hapus ulasan ini?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-link btn-sm px-0 text-danger">Hapus</button>
                                </form>
                            @endcan
                        </article>
                    @empty
                        <x-empty icon="chat-square-text" title="Belum ada ulasan." class="py-4">Jadilah yang pertama memberi rating setelah memakai materi ini.</x-empty>
                    @endforelse
                </div>
            </section>
        </div>

        <aside class="col-lg-4" data-soft-region="sidebar">
            <div class="panel panel-body mb-3 taped">
                @if ($file)
                    <a href="{{ route('materials.download', $material) }}" class="btn btn-gold w-100 py-2 mb-2" @if ($file->isExternal()) target="_blank" rel="noopener" @endif>
                        <i class="bi bi-{{ $file->isExternal() ? 'box-arrow-up-right' : 'download' }} me-1" aria-hidden="true"></i>
                        {{ $file->isExternal() ? 'Buka link Drive' : 'Unduh ('.$file->humanSize().')' }}
                    </a>
                @endif
                <form method="POST" action="{{ route('bookmarks.toggle', $material) }}" data-soft-form data-sound-instant="bookmark">
                    @csrf
                    <button class="btn btn-outline-primary w-100">
                        <i class="bi bi-bookmark{{ $isBookmarked ? '-fill' : '' }} me-1" aria-hidden="true"></i>
                        {{ $isBookmarked ? 'Hapus dari Tersimpan' : 'Simpan' }}
                    </button>
                </form>

                <dl class="meta-list mt-3">
                    <dt>Diunggah</dt><dd><x-author :user="$material->uploader" :anonymous="$material->is_anonymous" :course="$material->course" cohort /></dd>
                    @if ($material->lecturer)<dt>Dosen</dt><dd>{{ $material->lecturer }}</dd>@endif
                    <dt>Unduhan</dt><dd class="tabular">{{ number_format($material->download_count, 0, ',', '.') }} kali</dd>
                    <dt>Disimpan</dt><dd class="tabular">{{ $material->bookmarked_by_count }} orang</dd>
                    <dt>Tayang</dt><dd>{{ $material->reviewed_at?->translatedFormat('j F Y') ?? 'Belum' }}</dd>
                    @if ($material->reviewer)<dt>Ditinjau</dt><dd>{{ $material->reviewer->name }}</dd>@endif
                </dl>

                @if ($user->can('update', $material) || $user->can('delete', $material))
                    <hr>
                    <div class="d-flex gap-2">
                        @can('update', $material)
                            <a href="{{ route('materials.edit', $material) }}" class="btn btn-quiet btn-sm"><i class="bi bi-pencil me-1"></i>Ubah</a>
                        @endcan
                        @can('delete', $material)
                            <form method="POST" action="{{ route('materials.destroy', $material) }}" data-confirm="Pindahkan materi ini ke tempat sampah?">
                                @csrf @method('DELETE')
                                <button class="btn btn-quiet btn-sm text-danger"><i class="bi bi-trash3 me-1"></i>Hapus</button>
                            </form>
                        @endcan
                    </div>
                @endif
            </div>

            @if ($canModerate)
                <div class="panel mb-3">
                    <div class="panel-head"><h2>Moderasi</h2><x-status :material="$material" /></div>
                    <div class="panel-body">
                        @include('moderation._actions', ['material' => $material])
                        @if ($openReports->isNotEmpty())
                            <div class="alert alert-warning small mt-3 mb-0">
                                <strong>{{ $openReports->count() }} laporan terbuka.</strong>
                                <a href="{{ route('moderation.reports') }}" class="alert-link">Tinjau di antrean laporan</a>.
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            @if ($related->isNotEmpty())
                <div class="panel mb-3">
                    <div class="panel-head"><h2>Materi lain di {{ $material->course->name }}</h2></div>
                    <ul class="list-unstyled mb-0">
                        @foreach ($related as $r)
                            <li class="px-3 py-2 border-bottom small">
                                <a href="{{ route('materials.show', $r) }}" class="fw-semibold d-block">{{ $r->title }}</a>
                                <span class="text-secondary">{{ $r->type->name }} | {{ $r->academic_year }} | {{ $r->download_count }} unduhan</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @can('report', $material)
                <details class="panel panel-body small" @if ($errors->hasAny(['reason', 'details'])) open @endif>
                    <summary class="fw-semibold">Laporkan masalah pada materi ini</summary>
                    @if ($hasOpenReport)
                        <p class="text-secondary mt-2 mb-0">Laporan Anda sedang ditinjau moderator.</p>
                    @else
                        <form method="POST" action="{{ route('material-reports.store', $material) }}" data-soft-form data-sound="kertas" class="mt-2" novalidate>
                            @csrf
                            <label for="reason" class="form-label">Masalahnya</label>
                            <select id="reason" name="reason" class="form-select form-select-sm mb-2 @error('reason') is-invalid @enderror">
                                @foreach (config('bankilmu.report_reasons') as $key => $label)
                                    <option value="{{ $key }}" @selected(old('reason') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <label for="details" class="form-label">Keterangan</label>
                            <textarea id="details" name="details" rows="2" class="form-control form-control-sm mb-2 @error('details') is-invalid @enderror" placeholder="Contoh: halaman 3 sampai 5 kosong">{{ old('details') }}</textarea>
                            @error('details')<div class="invalid-feedback d-block mb-2">{{ $message }}</div>@enderror
                            <button class="btn btn-outline-danger btn-sm">Kirim laporan</button>
                        </form>
                    @endif
                </details>
            @endcan
        </aside>
    </div>
</div>
@endsection
