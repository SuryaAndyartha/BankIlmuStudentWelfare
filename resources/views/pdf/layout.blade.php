<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $title }}</title>
<style>
    @page { margin: 18mm 16mm 18mm 16mm; }
    body { font-family: Helvetica, Arial, sans-serif; font-size: 9.5pt; color: #1d2b44; }
    .head { border-bottom: 2px solid #c8962e; padding-bottom: 6px; margin-bottom: 14px; }
    .head table { width: 100%; }
    .org { font-size: 8.5pt; color: #5a6880; }
    h1 { font-size: 15pt; color: #142b4c; margin: 2px 0 0; }
    h2 { font-size: 11pt; color: #142b4c; margin: 16px 0 6px; }
    .meta { font-size: 8pt; color: #5a6880; text-align: right; }
    table.data { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
    table.data th { background: #142b4c; color: #fff; font-size: 8pt; text-align: left; padding: 5px 6px; }
    table.data td { border-bottom: 1px solid #d9dfe8; padding: 4px 6px; vertical-align: top; }
    table.data tr:nth-child(even) td { background: #f3f5f9; }
    .r { text-align: right; }
    .c { text-align: center; }
    .muted { color: #5a6880; }
    .total td { font-weight: bold; border-top: 1.5px solid #142b4c; background: #fff !important; }
    .summary { width: 100%; margin-bottom: 10px; }
    .summary td { border: 1px solid #d9dfe8; padding: 6px 8px; width: 33%; }
    .summary .v { font-size: 14pt; font-weight: bold; color: #142b4c; }
    .footer { position: fixed; bottom: -10mm; left: 0; right: 0; font-size: 7.5pt; color: #8a95a8; }
    .bar { background: #c8962e; height: 8px; }
</style>
</head>
<body>
<div class="footer">Bank Ilmu {{ config('bankilmu.himpunan') }} | Dibuat {{ $generatedAt->translatedFormat('j F Y H:i') }} oleh {{ $user->name }} | Cakupan: {{ $scope }}</div>
<div class="head">
    <table><tr>
        <td>
            <div class="org">{{ config('bankilmu.organization_full') }}</div>
            <h1>{{ $title }}</h1>
        </td>
        <td class="meta">@yield('period')</td>
    </tr></table>
</div>
@yield('body')
</body>
</html>
