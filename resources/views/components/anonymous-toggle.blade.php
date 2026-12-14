{{-- Centang "tampil sebagai anonim". $checked = nilai awal (default dari preferensi profil). --}}
@props(['checked' => false, 'id' => 'is_anonymous', 'label' => 'Tampilkan sebagai anonim'])
<div {{ $attributes->merge(['class' => 'form-check']) }}>
    <input type="hidden" name="is_anonymous" value="0">
    <input class="form-check-input" type="checkbox" name="is_anonymous" value="1" id="{{ $id }}" @checked(old('is_anonymous', $checked))>
    <label class="form-check-label" for="{{ $id }}">{{ $label }}</label>
    <div class="form-text mt-0">Nama Anda disembunyikan dari mahasiswa lain, tetapi tetap terlihat oleh moderator mata kuliah dan admin.</div>
</div>
