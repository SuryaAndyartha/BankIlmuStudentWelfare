<?php

namespace App\Http\Controllers;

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
}
