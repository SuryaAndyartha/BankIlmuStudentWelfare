<?php

namespace App\Support;

use App\Models\MaterialFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Penyimpanan berkas materi di disk privat (di luar public/), plus deteksi duplikat SHA-256.
 */
class MaterialStorage
{
    public static function disk(): \Illuminate\Contracts\Filesystem\Filesystem
    {
        return Storage::disk(config('bankilmu.storage_disk'));
    }

    public static function hashUpload(UploadedFile $file): string
    {
        return hash_file('sha256', $file->getRealPath());
    }

    /**
     * Cari berkas lain dengan hash yang sama (termasuk milik materi yang ada di tempat sampah).
     */
    public static function findDuplicate(string $hash, ?int $ignoreFileId = null): ?MaterialFile
    {
        return MaterialFile::query()
            ->where('file_hash', $hash)
            ->when($ignoreFileId, fn ($q) => $q->whereKeyNot($ignoreFileId))
            ->with('material')
            ->first();
    }

    /**
     * @return array{original_name: string, file_path: string, mime: string, size: int, file_hash: string}
     */
    public static function storeUpload(UploadedFile $file, string $hash): array
    {
        $ext = Str::lower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
        $path = $file->storeAs(config('bankilmu.storage_dir'), Str::uuid().'.'.$ext, config('bankilmu.storage_disk'));

        return [
            'original_name' => Str::limit($file->getClientOriginalName(), 250, ''),
            'file_path' => $path,
            'mime' => $file->getMimeType() ?: 'application/octet-stream',
            'size' => $file->getSize(),
            'file_hash' => $hash,
        ];
    }

    /**
     * Simpan isi berkas yang dibuat aplikasi (dipakai seeder).
     *
     * @return array{original_name: string, file_path: string, mime: string, size: int, file_hash: string}
     */
    public static function storeContents(string $contents, string $originalName, string $mime): array
    {
        $ext = pathinfo($originalName, PATHINFO_EXTENSION) ?: 'bin';
        $path = config('bankilmu.storage_dir').'/'.Str::uuid().'.'.$ext;
        static::disk()->put($path, $contents);

        return [
            'original_name' => $originalName,
            'file_path' => $path,
            'mime' => $mime,
            'size' => strlen($contents),
            'file_hash' => hash('sha256', $contents),
        ];
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            static::disk()->delete($path);
        }
    }
}
