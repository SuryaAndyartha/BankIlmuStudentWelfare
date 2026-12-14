<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Support\ActivityLogger;
use App\Support\MaterialStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TrashController extends Controller
{
    public function index(): View
    {
        return view('admin.trash', [
            'materials' => Material::onlyTrashed()
                ->with(['course', 'type', 'uploader', 'file'])
                ->latest('deleted_at')
                ->paginate(20),
        ]);
    }

    public function restore(int $id): RedirectResponse
    {
        $material = Material::onlyTrashed()->findOrFail($id);
        $this->authorize('restore', $material);

        $material->restore();
        ActivityLogger::log('material.restored', "Memulihkan materi \"{$material->title}\"", $material);

        return back()->with('status', "\"{$material->title}\" dipulihkan dengan status {$material->status_label}.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $material = Material::onlyTrashed()->with('files')->findOrFail($id);
        $this->authorize('forceDelete', $material);

        $title = $material->title;
        DB::transaction(function () use ($material) {
            foreach ($material->files as $file) {
                MaterialStorage::delete($file->file_path);
            }
            // Permintaan yang tertaut tidak ikut terhapus (kolomnya nullOnDelete).
            $material->forceDelete();
        });

        ActivityLogger::log('material.force_deleted', "Menghapus permanen materi \"{$title}\"");

        return back()->with('status', "\"{$title}\" dihapus permanen beserta berkasnya.");
    }
}
