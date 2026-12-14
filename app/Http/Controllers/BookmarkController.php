<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookmarkController extends Controller
{
    public function index(Request $request): View
    {
        $materials = $request->user()->bookmarks()
            ->with(['course', 'type', 'file', 'uploader'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByPivot('created_at', 'desc')
            ->paginate(12);

        return view('bookmarks.index', compact('materials'));
    }

    public function toggle(Request $request, Material $material): RedirectResponse
    {
        $this->authorize('view', $material);

        $result = $request->user()->bookmarks()->toggle($material->id);
        $saved = ! empty($result['attached']);

        return back()->with('status', $saved ? 'Materi disimpan ke daftar Tersimpan.' : 'Materi dihapus dari daftar Tersimpan.');
    }
}
