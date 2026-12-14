<?php

namespace App\Http\Controllers;

use App\Models\Download;
use App\Models\Material;
use App\Support\MaterialStorage;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Berkas materi disimpan di luar public/, jadi pratinjau dan unduhan hanya lewat sini.
 */
class MaterialFileController extends Controller
{
    public function preview(Material $material): Response
    {
        $this->authorize('view', $material);

        $file = $material->file;
        abort_unless($file && $file->isPdf(), 404, 'Pratinjau hanya tersedia untuk berkas PDF.');

        $disk = MaterialStorage::disk();
        abort_unless($disk->exists($file->file_path), 404, 'Berkas tidak ditemukan di penyimpanan.');

        return response()->file($disk->path($file->file_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.addslashes($file->original_name).'"',
            'Cache-Control' => 'private, max-age=600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function download(Request $request, Material $material): Response
    {
        $this->authorize('download', $material);

        $file = $material->file;
        abort_unless($file, 404);

        // Hitung unduhan hanya untuk materi yang tayang dan bukan oleh pengunggahnya sendiri.
        if ($material->isApproved() && $material->uploader_id !== $request->user()->id) {
            Download::create([
                'material_id' => $material->id,
                'material_file_id' => $file->id,
                'user_id' => $request->user()->id,
                'ip_address' => $request->ip(),
                'created_at' => now(),
            ]);
            $material->increment('download_count');
        }

        if ($file->isExternal()) {
            return redirect()->away($file->external_url);
        }

        $disk = MaterialStorage::disk();
        abort_unless($disk->exists($file->file_path), 404, 'Berkas tidak ditemukan di penyimpanan.');

        return $disk->download($file->file_path, $file->original_name);
    }
}
