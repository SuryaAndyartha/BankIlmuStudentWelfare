<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Material $material): RedirectResponse
    {
        $this->authorize('review', $material);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
            'is_anonymous' => ['nullable', 'boolean'],
        ], [
            'rating.required' => 'Pilih jumlah bintang dulu.',
        ]);

        $data['is_anonymous'] = $request->boolean('is_anonymous');

        Review::updateOrCreate(
            ['material_id' => $material->id, 'user_id' => $request->user()->id],
            $data,
        );

        return redirect(route('materials.show', $material).'#ulasan')->with('status', 'Ulasan Anda disimpan.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $this->authorize('delete', $review);
        $material = $review->material;
        $review->delete();

        return redirect(route('materials.show', $material).'#ulasan')->with('status', 'Ulasan dihapus.');
    }
}
