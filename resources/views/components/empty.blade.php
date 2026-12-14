@props(['icon' => 'inbox', 'title'])
<div {{ $attributes->merge(['class' => 'empty']) }}>
    <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
    <strong>{{ $title }}</strong>
    @if (trim($slot))<div class="small">{{ $slot }}</div>@endif
</div>
