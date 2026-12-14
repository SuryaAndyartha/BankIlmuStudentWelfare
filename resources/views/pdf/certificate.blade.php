<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Sertifikat {{ $certificate->number }}</title>
<style>
    @page { margin: 0; }
    body { margin: 0; font-family: Helvetica, Arial, sans-serif; color: #2e2b27; }
    .frame { position: absolute; top: 12mm; left: 12mm; right: 12mm; bottom: 12mm; border: 3px solid #34435a; }
    .inner { position: absolute; top: 16mm; left: 16mm; right: 16mm; bottom: 16mm; border: 1px solid #b8935a; padding: 16mm 22mm; }
    /* Rak buku kecil yang berdiri di atas garis emas bagian dalam. */
    .spines { position: absolute; left: 30mm; bottom: 16.4mm; }
    .spine { display: inline-block; width: 9mm; background: #34435a; margin-right: 1.5mm; border-top: 2px solid #b8935a; }
    .org { font-size: 10pt; color: #685f53; }
    .title { font-size: 34pt; font-weight: bold; color: #34435a; margin: 6mm 0 2mm; }
    .sub { font-size: 12pt; color: #7a5a24; font-weight: bold; }
    .given { margin-top: 12mm; font-size: 11pt; color: #685f53; }
    .name { font-size: 26pt; font-weight: bold; color: #34435a; margin: 2mm 0; border-bottom: 1.5px solid #b8935a; display: inline-block; padding-bottom: 2mm; }
    .nrp { font-size: 10pt; color: #685f53; }
    .body { font-size: 11.5pt; line-height: 1.6; margin-top: 7mm; max-width: 190mm; }
    /* Diposisikan terhadap halaman (bukan .inner) karena Dompdf tidak menghitung padding untuk anak absolut. */
    .sign { position: absolute; right: 34mm; bottom: 28mm; text-align: center; font-size: 10pt; width: 70mm; }
    .sign .line { border-top: 1px solid #2e2b27; margin-top: 18mm; padding-top: 2mm; font-weight: bold; }
    .number { position: absolute; right: 34mm; top: 26mm; font-size: 9pt; color: #685f53; }
</style>
</head>
<body>
<div class="frame"></div>
<div class="number">No. {{ $certificate->number }}</div>
<div class="inner">
    <div class="org">{{ config('bankilmu.organization_full') }}</div>
    <div class="title">Sertifikat Apresiasi</div>
    <div class="sub">Kontributor Bank Ilmu periode {{ $certificate->period }}</div>

    <div class="given">Diberikan kepada</div>
    <div class="name">{{ $certificate->user->name }}</div>
    @if ($certificate->user->nrp)<div class="nrp">NRP {{ $certificate->user->nrp }}</div>@endif

    <div class="body">
        atas kontribusinya membagikan <strong>{{ $certificate->materials_count }} materi kuliah</strong> yang telah ditinjau dan
        diunduh sebanyak <strong>{{ number_format($certificate->downloads_count, 0, ',', '.') }} kali</strong> oleh mahasiswa
        {{ config('bankilmu.himpunan') }}. Terima kasih telah membantu teman-teman belajar.
    </div>

</div>
<div class="sign">
    Surabaya, {{ $certificate->issued_at->translatedFormat('j F Y') }}
    <div class="line">{{ $certificate->issuer?->name ?? 'Admin '.config('bankilmu.organization') }}</div>
    {{ config('bankilmu.organization') }}
</div>
<div class="spines">
    @foreach ([[18, '#3d4d66'], [26, '#8a5546'], [14, '#5f6f56'], [30, '#4a666b'], [22, '#665062'], [16, '#735d3b'], [28, '#4a4f5c'], [20, '#4b5d4e']] as [$h, $cloth])<span class="spine" style="height: {{ $h }}mm; background: {{ $cloth }}"></span>@endforeach
</div>
</body>
</html>
