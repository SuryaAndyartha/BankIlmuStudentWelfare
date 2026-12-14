@props(['material'])
<span {{ $attributes->merge(['class' => 'status-line text-'.$material->status_tone]) }}>{{ $material->status_label }}</span>
