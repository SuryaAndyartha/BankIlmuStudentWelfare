{{--
    Nama penulis yang menghormati pilihan anonim.
    <x-author :user="$m->uploader" :anonymous="$m->is_anonymous" :course="$m->course" cohort />
--}}
@props(['user', 'anonymous' => false, 'course' => null, 'cohort' => false])
@php($visible = \App\Support\Identity::visibleTo(auth()->user(), $user, (bool) $anonymous, $course))
@if ($visible)
    <span {{ $attributes }}>{{ $user?->name }}@if ($cohort && $user?->cohortLabel()) <span class="text-secondary fw-normal">({{ $user->cohortLabel() }})</span>@endif</span>@if ($anonymous) <span class="anon-badge" title="Mahasiswa lain melihat ini sebagai Anonim"><i class="bi bi-incognito" aria-hidden="true"></i> anonim</span>@endif
@else
    <span {{ $attributes->merge(['class' => 'anon-name']) }}><i class="bi bi-incognito" aria-hidden="true"></i> Anonim</span>
@endif
