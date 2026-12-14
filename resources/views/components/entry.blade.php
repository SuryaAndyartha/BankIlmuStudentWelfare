@props(['material', 'bookmarked' => false, 'showStatus' => false])
@php($file = $material->file)
<li class="entry">
    <div class="entry-icon" aria-hidden="true">
        <i class="bi bi-{{ $material->type->icon }}"></i>
        <span class="ext">{{ strtoupper($file?->extension() ?? '–') }}</span>
    </div>
    <div class="min-w-0">
        <div class="d-flex flex-wrap gap-2 mb-1">
            <span class="type-tag">{{ $material->type->name }}</span>
            <span @class(['program-tag', 'is-shared' => $material->course->isShared()]) title="{{ $material->course->programName() }}">{{ $material->course->programShort() }}</span>
            <span class="year-tag">{{ $material->academic_year }}</span>
            @if ($showStatus)<x-status :material="$material" />@endif
        </div>
        <h3 class="entry-title"><a href="{{ route('materials.show', $material) }}">{{ $material->title }}</a></h3>
        <div class="entry-course">
            <span class="code">{{ $material->course->code }}</span> {{ $material->course->name }}, semester {{ $material->course->semester }}
            @if ($material->relationLoaded('uploader') && $material->uploader)
                <span class="d-none d-sm-inline">| oleh <x-author :user="$material->uploader" :anonymous="$material->is_anonymous" :course="$material->course" /></span>
            @endif
        </div>
        @if ($material->description)
            <p class="entry-desc">{{ $material->description }}</p>
        @endif
    </div>
    <div class="entry-meta">
        <span class="downloads tabular"><i class="bi bi-download me-1" aria-hidden="true"></i>{{ number_format($material->download_count, 0, ',', '.') }}<span class="visually-hidden"> unduhan</span></span>
        <x-stars :value="$material->reviews_avg_rating" :count="$material->reviews_count ?? null" />
        @if ($bookmarked)
            <span class="text-gold small"><i class="bi bi-bookmark-fill" aria-hidden="true"></i> Tersimpan</span>
        @endif
    </div>
</li>
