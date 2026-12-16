{{--
    Rak semester: deretan buku di atas papan kayu. Tinggi buku mengikuti jumlah materi.
    $shelf  = [semester => jumlah materi]
    $active = semester terpilih (opsional)
    $link   = fn (semester) => url. Tanpa $link, rak hanya dekorasi (halaman login).
    $size   = 'sm' untuk rak kecil (opsional)
--}}
@php
    // Skala tinggi logaritmik dengan target minimum 12 materi agar rak "terisi"
    // seiring waktu dan satu semester yang padat tidak membuat buku lain terlalu pendek.
    $decorative = empty($link);
    $ceiling = max($decorative ? 10 : 12, (int) collect($shelf)->max());
    $roman = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII'];
    $activeSemester = (int) ($active ?? 0);
    $tvUrl = $decorative ? null : config('bankilmu.youtube_url');
@endphp
<div @class(['bookshelf', 'bookshelf-sm' => ($size ?? null) === 'sm']) @if ($decorative) aria-hidden="true" @endif>
    <div class="books" @unless ($decorative) role="list" aria-label="Pilih semester" @endunless>
        @foreach (range(1, 8) as $s)
            @php
                $n = (int) ($shelf[$s] ?? 0);
                $isActive = $activeSemester === $s;
                $classes = ['book', 'book-'.$s, 'is-active' => $isActive, 'is-empty' => $n === 0 && ! $decorative];
                $fill = $n > 0 ? round(min(1, log1p($n) / log1p($ceiling)), 2) : 0;
                $style = '--fill: '.$fill;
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
        @if ($tvUrl)
            {{-- TV tabung kecil: tautan ke kanal video tutorial. --}}
            <a class="shelf-tv" href="{{ $tvUrl }}" target="_blank" rel="noopener" data-sound-click="bookmark"
               aria-label="Video tutorial {{ config('bankilmu.organization') }} di YouTube (tab baru)">
                <span class="tv-antenna" aria-hidden="true"></span>
                <span class="tv-body" aria-hidden="true">
                    <span class="tv-screen"><i class="bi bi-play-fill"></i></span>
                    <span class="tv-controls"><span class="tv-knob"></span><span class="tv-knob"></span><span class="tv-grille"></span></span>
                </span>
                <span class="tv-tag" aria-hidden="true">Video tutorial</span>
            </a>
        @endif
    </div>
    <div class="shelf-plank" aria-hidden="true"></div>
    @if ($tvUrl)
        {{-- Di layar sempit TV tidak muat di rak; gantinya secarik kertas di bawah papan. --}}
        <a class="tv-slip" href="{{ $tvUrl }}" target="_blank" rel="noopener" data-sound-click="bookmark">
            <i class="bi bi-tv" aria-hidden="true"></i>
            <span>Video tutorial {{ config('bankilmu.organization') }} di YouTube</span>
            <i class="bi bi-box-arrow-up-right small" aria-hidden="true"></i>
        </a>
    @endif
</div>
