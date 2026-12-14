@extends('layouts.app')
@section('title', 'Pengguna')
@section('staff', true)

@section('content')
<div class="mb-3">
    <h1 class="h3 mb-1">Pengguna</h1>
    <p class="text-secondary small mb-0">Naikkan mahasiswa menjadi moderator dan tugaskan mata kuliahnya, atau tangguhkan akun yang bermasalah.</p>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <label for="uq" class="visually-hidden">Cari</label>
        <input id="uq" type="search" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari nama, email, atau NRP">
    </div>
    <div class="col-4 col-md-2">
        <label for="up" class="visually-hidden">Prodi</label>
        <select id="up" name="prodi" class="form-select form-select-sm">
            <option value="">Semua prodi</option>
            @foreach (\App\Support\Programs::all() as $code => $p)<option value="{{ $code }}" @selected($program === (string) $code)>{{ $p['short'] }}</option>@endforeach
        </select>
    </div>
    <div class="col-4 col-md-2">
        <label for="ur" class="visually-hidden">Role</label>
        <select id="ur" name="role" class="form-select form-select-sm">
            <option value="">Semua role</option>
            @foreach ($roles as $r)<option value="{{ $r->name }}" @selected($role === $r->name)>{{ $r->label }}</option>@endforeach
        </select>
    </div>
    <div class="col-4 col-md-2">
        <label for="ua" class="visually-hidden">Angkatan</label>
        <select id="ua" name="angkatan" class="form-select form-select-sm">
            <option value="">Semua angkatan</option>
            @foreach ($angkatanOptions as $a)<option value="{{ $a }}" @selected($angkatan === $a)>{{ $a }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-primary btn-sm w-100">Terapkan</button></div>
</form>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-dense table-hover">
            <thead><tr><th>Nama</th><th>NRP / email</th><th>Prodi</th><th>Angkatan</th><th>Role</th><th class="text-end">Materi</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td class="fw-semibold">{{ $u->name }}</td>
                        <td class="tabular">{{ $u->nrp ?? $u->email }}</td>
                        <td>{{ \App\Support\Programs::short($u->program_code) ?? '–' }}</td>
                        <td>{{ $u->angkatan ?? '–' }}</td>
                        <td>
                            {{ $u->role->label }}
                            @if ($u->isModerator())<span class="text-secondary">({{ $u->moderated_courses_count }} matkul)</span>@endif
                        </td>
                        <td class="text-end tabular">{{ $u->materials_count }}</td>
                        <td>
                            @if ($u->status === 'active')
                                <span class="status-line text-success">Aktif</span>
                            @else
                                <span class="status-line text-danger">Ditangguhkan</span>
                            @endif
                        </td>
                        <td class="text-end"><a href="{{ route('admin.users.edit', $u) }}" class="btn btn-quiet btn-sm">Kelola</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8"><x-empty icon="people" title="Tidak ada pengguna yang cocok." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
