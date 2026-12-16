{{-- Tombol aksi moderasi untuk satu materi. Dipakai di antrean dan halaman detail. --}}
@php($bag = 'reject'.$material->id)
<div class="d-flex flex-wrap gap-2">
    @if (in_array($material->status, ['pending', 'rejected'], true))
        <form method="POST" action="{{ route('moderation.approve', $material) }}" data-soft-form data-sound="berhasil">
            @csrf
            <button class="btn btn-success btn-sm"><i class="bi bi-check2 me-1"></i>Setujui</button>
        </form>
    @endif
    @if ($material->status === 'approved')
        <form method="POST" action="{{ route('moderation.hide', $material) }}" data-soft-form data-sound="kertas" data-confirm="Sembunyikan materi ini dari katalog?">
            @csrf
            <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye-slash me-1"></i>Sembunyikan</button>
        </form>
    @endif
    @if ($material->status === 'hidden')
        <form method="POST" action="{{ route('moderation.unhide', $material) }}" data-soft-form data-sound="berhasil">
            @csrf
            <button class="btn btn-outline-success btn-sm"><i class="bi bi-eye me-1"></i>Tampilkan lagi</button>
        </form>
    @endif
    @if ($material->status === 'pending')
        <button class="btn btn-outline-danger btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#tolak{{ $material->id }}"
                aria-expanded="{{ $errors->$bag->any() ? 'true' : 'false' }}" aria-controls="tolak{{ $material->id }}">
            <i class="bi bi-x-lg me-1"></i>Tolak
        </button>
    @endif
</div>
@if ($material->status === 'pending')
    <form method="POST" action="{{ route('moderation.reject', $material) }}" data-soft-form data-sound="kertas" id="tolak{{ $material->id }}" @class(['collapse mt-2', 'show' => $errors->$bag->any()]) novalidate>
        @csrf
        <label for="alasan{{ $material->id }}" class="form-label small">Alasan penolakan (dikirim ke pengunggah)</label>
        <textarea id="alasan{{ $material->id }}" name="reject_reason" rows="2" class="form-control form-control-sm @if ($errors->$bag->any()) is-invalid @endif"
                  placeholder="Contoh: berkas hanya berisi sampul, unggah ulang dengan isi lengkap.">{{ old('reject_reason') }}</textarea>
        @if ($errors->$bag->any())<div class="invalid-feedback">{{ $errors->$bag->first('reject_reason') }}</div>@endif
        <button class="btn btn-danger btn-sm mt-2">Kirim penolakan</button>
    </form>
@endif
