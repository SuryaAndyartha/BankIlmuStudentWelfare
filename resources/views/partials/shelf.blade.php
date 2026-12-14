{{--
    Rak semester: deretan buku di atas papan kayu. Tinggi buku mengikuti jumlah materi.
    $shelf  = [semester => jumlah materi]
    $active = semester terpilih (opsional)
    $link   = fn (semester) => url. Tanpa $link, rak hanya dekorasi (halaman login).
    $size   = 'sm' untuk rak kecil (opsional)
--}}
@php
    $max = max(1, (int) collect($shelf)->max());
    $roman = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII'];
    $decorative = empty($link);
    $activeSemester = (int) ($active ?? 0);
@endphp
<div @class(['bookshelf', 'bookshelf-sm' => ($size ?? null) === 'sm']) @if ($decorative) aria-hidden="true" @endif>
    <div class="books" @unless ($decorative) role="list" aria-label="Pilih semester" @endunless>
        @foreach (range(1, 8) as $s)
            @php
                $n = (int) ($shelf[$s] ?? 0);
                $isActive = $activeSemester === $s;
                $classes = ['book', 'book-'.$s, 'is-active' => $isActive, 'is-empty' => $n === 0 && ! $decorative];
                $style = '--fill: '.round($n / $max, 2);
            @endphp
            @if ($decorative)
                <span @class($classes) style="{{ $style }}">
            @else
                <a role="listitem" href="{{ $link($s) }}" @class($classes) style="{{ $style }}"
                   aria-label="Semester {{ $s }}, {{ $n }} materi" @if ($isActive) aria-current="true" @endif>
            @endif
                <span class="book-band" aria-hidden="true"></span>
                <span class="book-plate" aria-hidden="true">{{ $roman[$s] }}</span>
                <span class="book-title" aria-hidden="true">Semester</span>
                @unless ($decorative)
                    <span class="book-count tabular" aria-hidden="true"><strong>{{ $n }}</strong><span class="book-count-unit">materi</span></span>
                @endunless
                <span class="book-band" aria-hidden="true"></span>
            @if ($decorative)</span>@else</a>@endif
        @endforeach
        {{-- Dua buku tidur di ujung rak, sekadar supaya rak terasa dipakai. --}}
        <span class="book-stack" aria-hidden="true"><span></span><span></span></span>
    </div>
    <div class="shelf-plank" aria-hidden="true"></div>
</div>
