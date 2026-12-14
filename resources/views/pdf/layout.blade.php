<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $title }}</title>
<style>
    @page { margin: 18mm 16mm 18mm 16mm; }
    body { font-family: Helvetica, Arial, sans-serif; font-size: 9.5pt; color: #2e2b27; }
    .head { border-bottom: 2px solid #b8935a; padding-bottom: 6px; margin-bottom: 14px; }
    .head table { width: 100%; }
    .org { font-size: 8.5pt; color: #685f53; }
    h1 { font-size: 15pt; color: #34435a; margin: 2px 0 0; }
    h2 { font-size: 11pt; color: #34435a; margin: 16px 0 6px; }
    .meta { font-size: 8pt; color: #685f53; text-align: right; }
    table.data { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
    table.data th { background: #34435a; color: #fff; font-size: 8pt; text-align: left; padding: 5px 6px; }
    table.data td { border-bottom: 1px solid #ddd4c4; padding: 4px 6px; vertical-align: top; }
    table.data tr:nth-child(even) td { background: #f6f1e8; }
    .r { text-align: right; }
    .c { text-align: center; }
    .muted { color: #685f53; }
    .total td { font-weight: bold; border-top: 1.5px solid #34435a; background: #fff !important; }
    .summary { width: 100%; margin-bottom: 10px; }
    .summary td { border: 1px solid #ddd4c4; padding: 6px 8px; width: 33%; }
    .summary .v { font-size: 14pt; font-weight: bold; color: #34435a; }
    .footer { position: fixed; bottom: -10mm; left: 0; right: 0; font-size: 7.5pt; color: #8a95a8; }
    .bar { background: #b8935a; height: 8px; }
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
