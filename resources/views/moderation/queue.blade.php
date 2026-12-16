@extends('layouts.app')
@section('title', 'Antrean moderasi')
@section('staff', true)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">Antrean materi</h1>
        <p class="text-secondary small mb-0">
            @if (auth()->user()->isAdmin()) Semua mata kuliah. @else {{ $courses->count() }} mata kuliah yang ditugaskan kepada Anda. @endif
            Materi terlama tampil paling atas.
        </p>
    </div>
    <form method="GET" class="d-flex gap-2">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <label for="mMatkul" class="visually-hidden">Mata kuliah</label>
        <select id="mMatkul" name="matkul" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua mata kuliah</option>
            @foreach ($courses as $c)
                <option value="{{ $c->id }}" @selected((int) ($filters['matkul'] ?? 0) === $c->id)>{{ $c->code }} {{ $c->name }}</option>
            @endforeach
        </select>
    </form>
</div>

<div data-soft-region="moderation-queue">
<ul class="nav nav-underline small mb-3">
    @foreach ($tabs as $key => $label)
        <li class="nav-item">
            <a @class(['nav-link', 'active' => $tab === $key]) href="{{ route('moderation.queue', ['tab' => $key] + request()->only('matkul')) }}">{{ $label }} <span class="text-secondary">({{ $counts[$key] ?? 0 }})</span></a>
        </li>
    @endforeach
</ul>

<div class="panel">
    @if ($materials->isEmpty())
        <x-empty icon="check2-all" title="{{ $tab === 'pending' ? 'Antrean kosong. Semua materi sudah ditinjau.' : 'Tidak ada materi di sini.' }}" />
    @else
        <div class="table-responsive">
            <table class="table table-dense align-middle">
                <thead>
                    <tr>
                        <th>Materi</th>
                        <th>Mata kuliah</th>
                        <th>{{ $tab === 'pending' ? 'Pengunggah' : 'Peninjau' }}</th>
                        <th style="width: 1%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($materials as $m)
                        <tr>
                            <td style="min-width: 220px">
                                <a href="{{ route('materials.show', $m) }}" class="cell-title">{{ $m->title }}</a>
                                <div class="text-secondary">
                                    {{ $m->type->name }} | {{ $m->academic_year }} |
                                    @if ($m->file?->isExternal())
                                        <i class="bi bi-google"></i> link Drive
                                    @elseif ($m->file)
                                        {{ strtoupper($m->file->extension()) }} {{ $m->file->humanSize() }}
                                    @endif
                                </div>
                                @if ($tab === 'rejected' && $m->reject_reason)<div class="text-danger">{{ $m->reject_reason }}</div>@endif
                            </td>
                            <td><strong>{{ $m->course->code }}</strong><div class="text-secondary">{{ $m->course->name }}</div></td>
                            <td>
                                @if ($tab === 'pending')
                                    <x-author :user="$m->uploader" :anonymous="$m->is_anonymous" :course="$m->course" />
                                    <div class="text-secondary"><span class="tabular">{{ $m->uploader->nrp ?? 'admin' }}</span> | {{ $m->created_at->diffForHumans() }}</div>
                                @else
                                    {{ $m->reviewer?->name ?? '–' }}
                                    <div class="text-secondary">{{ $m->reviewed_at?->translatedFormat('j M Y') }} | oleh {{ $m->uploader->name }}</div>
                                @endif
                            </td>
                            <td style="min-width: 190px">@include('moderation._actions', ['material' => $m])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
<div class="mt-3">{{ $materials->links() }}</div>
</div>
@endsection
