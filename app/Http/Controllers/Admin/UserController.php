<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Role;
use App\Models\User;
use App\Support\ActivityLogger;
use App\Support\Notifier;
use App\Support\Programs;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $role = $request->query('role');
        $angkatan = $request->integer('angkatan') ?: null;
        $program = Programs::exists($request->query('prodi')) ? $request->query('prodi') : null;

        $users = User::query()
            ->with('role')
            ->withCount(['materials', 'moderatedCourses'])
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")->orWhere('nrp', 'like', "%{$q}%")))
            ->when($role, fn ($query, $r) => $query->whereHas('role', fn ($w) => $w->where('name', $r)))
            ->when($angkatan, fn ($query, $a) => $query->where('angkatan', $a))
            ->when($program, fn ($query, $p) => $query->where('program_code', $p))
            ->orderBy('role_id')
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => Role::orderBy('id')->get(),
            'angkatanOptions' => User::whereNotNull('angkatan')->distinct()->orderByDesc('angkatan')->pluck('angkatan'),
            'q' => $q,
            'role' => $role,
            'angkatan' => $angkatan,
            'program' => $program,
        ]);
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user->load(['role', 'moderatedCourses']),
            'roles' => Role::orderBy('id')->get(),
            'courses' => Course::ordered()->get()->groupBy('semester'),
            'stats' => [
                'materials' => $user->materials()->count(),
                'downloads' => (int) $user->materials()->sum('download_count'),
                'reviews' => $user->reviews()->count(),
            ],
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role_id' => ['required', Rule::exists('roles', 'id')],
            'status' => ['required', Rule::in(['active', 'suspended'])],
            'courses' => ['nullable', 'array'],
            'courses.*' => ['integer', Rule::exists('courses', 'id')],
        ]);

        if ($user->is($request->user()) && ((int) $data['role_id'] !== $user->role_id || $data['status'] !== 'active')) {
            return back()->withErrors(['role_id' => 'Anda tidak bisa menurunkan role atau menangguhkan akun sendiri.']);
        }

        $oldRole = $user->role?->label;
        $user->update(['role_id' => $data['role_id'], 'status' => $data['status']]);
        $user->load('role');

        // Penugasan mata kuliah hanya relevan untuk moderator.
        $user->moderatedCourses()->sync($user->isModerator() ? ($data['courses'] ?? []) : []);

        ActivityLogger::log('user.updated', "Mengubah akun {$user->name}: role {$user->role->label}, status {$data['status']}", $user, [
            'mata_kuliah' => count($data['courses'] ?? []),
        ]);

        if ($oldRole !== $user->role->label) {
            Notifier::send($user, 'role_changed', "Role akun Anda sekarang {$user->role->label}.", route('profile', [], false));
        }

        return redirect()->route('admin.users.index')->with('status', "Akun {$user->name} diperbarui.");
    }
}
