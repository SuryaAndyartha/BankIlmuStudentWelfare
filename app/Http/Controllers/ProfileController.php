<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Halaman profil. Penyimpanan nama dan password ditangani rute Fortify
 * (PUT /user/profile-information dan PUT /user/password).
 */
class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user()->load(['role', 'moderatedCourses' => fn ($q) => $q->ordered()]);

        return view('profile.show', [
            'user' => $user,
            'semester' => $user->currentSemester(),
        ]);
    }

    /** Preferensi privasi: anonim secara bawaan dan tampil/tidak di papan kontributor. */
    public function updatePrivacy(Request $request): RedirectResponse
    {
        $request->user()->update([
            'anonymous_by_default' => $request->boolean('anonymous_by_default'),
            'hide_from_leaderboard' => $request->boolean('hide_from_leaderboard'),
        ]);

        return back()->with('status', 'Pengaturan privasi disimpan.');
    }
}
