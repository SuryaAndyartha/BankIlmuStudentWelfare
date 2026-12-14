<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $material->title }}</title>
<style>
    @page { margin: 22mm 20mm 20mm 20mm; }
    body { font-family: Helvetica, Arial, sans-serif; font-size: 10.5pt; color: #1d2b44; line-height: 1.55; }
    .band { border-bottom: 2px solid #c8962e; padding-bottom: 8px; margin-bottom: 18px; }
    .band .course { font-size: 9pt; color: #5a6880; }
    h1 { font-size: {{ $landscape ? '24pt' : '17pt' }}; color: #142b4c; margin: 4px 0 2px; line-height: 1.25; }
    .meta { font-size: 8.5pt; color: #5a6880; }
    h2 { font-size: {{ $landscape ? '20pt' : '12.5pt' }}; color: #142b4c; margin: 18px 0 6px; }
    p { margin: 0 0 8px; }
    ul, ol { margin: 0 0 10px 18px; padding: 0; }
    li { margin-bottom: 4px; }
    pre { background: #f1f3f7; border-left: 3px solid #142b4c; padding: 8px 10px; font-family: Courier, monospace; font-size: 8.5pt; }
    .slide { page-break-after: always; padding-top: 30px; }
    .slide:last-child { page-break-after: auto; }
    .slide li { font-size: 15pt; margin-bottom: 10px; }
    .slide p { font-size: 11pt; color: #5a6880; }
    .footer { position: fixed; bottom: -10mm; left: 0; right: 0; font-size: 7.5pt; color: #8a95a8; }
</style>
</head>
<body>
<div class="footer">Bank Ilmu {{ config('bankilmu.himpunan') }} | Materi contoh untuk demo, disusun ulang oleh {{ $uploader->name }}</div>

<div class="band">
    <div class="course">{{ $course->code }} {{ $course->name }} | Semester {{ $course->semester }} | {{ $type->name }}</div>
    <h1>{{ $material->title }}</h1>
    <div class="meta">Tahun ajaran {{ $material->academic_year }} | Dosen: {{ $material->lecturer }}</div>
</div>

@foreach ($sections as $section)
    <div class="{{ $landscape ? 'slide' : '' }}">
        <h2>{{ $section['heading'] }}</h2>
        @foreach ($section['paragraphs'] as $p)
            <p>{{ $p }}</p>
        @endforeach
        @if (str_starts_with($type->slug, 'soal') || $type->slug === 'tugas-dan-kuis')
            <ol>@foreach ($section['bullets'] as $b)<li>{{ $b }}</li>@endforeach</ol>
        @else
            <ul>@foreach ($section['bullets'] as $b)<li>{{ $b }}</li>@endforeach</ul>
        @endif
        @isset($section['code'])
            <pre>{{ $section['code'] }}</pre>
        @endisset
    </div>
@endforeach
</body>
</html>
