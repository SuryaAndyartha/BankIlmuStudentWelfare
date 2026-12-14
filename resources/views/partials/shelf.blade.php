{{-- Rak semester: $shelf = [semester => jumlah materi], $active = semester terpilih, $link = fn(semester) --}}
@php($max = max(1, (int) collect($shelf)->max()))
<div class="shelf" role="list" aria-label="Pilih semester">
    @foreach (range(1, 8) as $s)
        @php($n = (int) ($shelf[$s] ?? 0))
        <a role="listitem" href="{{ $link($s) }}" @class(['spine', 'is-active' => (int) ($active ?? 0) === $s])
           style="--fill: {{ round($n / $max, 2) }}"
           @if ((int) ($active ?? 0) === $s) aria-current="true" @endif>
            <span>
                <span class="spine-label d-block">Semester</span>
                <span class="spine-num d-block">{{ $s }}</span>
            </span>
            <span class="spine-count tabular">{{ $n }} materi</span>
        </a>
    @endforeach
</div>
