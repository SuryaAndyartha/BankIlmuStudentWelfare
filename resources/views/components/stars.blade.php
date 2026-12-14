@props(['value' => null, 'count' => null])
@php($v = $value !== null ? round((float) $value * 2) / 2 : null)
@if ($v)
    <span {{ $attributes->merge(['class' => 'stars']) }} title="Rating {{ number_format((float) $value, 1, ',', '') }} dari 5">
        @for ($i = 1; $i <= 5; $i++)
            <i class="bi {{ $v >= $i ? 'bi-star-fill' : ($v >= $i - 0.5 ? 'bi-star-half' : 'bi-star') }}" aria-hidden="true"></i>
        @endfor
        <span class="text-body-secondary ms-1 small">{{ number_format((float) $value, 1, ',', '') }}@if ($count !== null) ({{ $count }})@endif</span>
        <span class="visually-hidden">Rating {{ number_format((float) $value, 1, ',', '') }} dari 5</span>
    </span>
@else
    <span {{ $attributes->merge(['class' => 'text-body-secondary small']) }}>Belum ada rating</span>
@endif
