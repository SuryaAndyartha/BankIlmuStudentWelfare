<?php

namespace App\Http\Controllers\Moderation;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Material;
use App\Support\ActivityLogger;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QueueController extends Controller
{
    public const TABS = [
        'pending' => 'Menunggu',
        'hidden' => 'Disembunyikan',
        'rejected' => 'Ditolak',
        'approved' => 'Disetujui',
    ];

    public function index(Request $request): View
    {
        $user = $request->user();
        $filters = $request->validate([
            'tab' => ['nullable', Rule::in(array_keys(self::TABS))],
            'matkul' => ['nullable', 'integer'],
        ]);
        $tab = $filters['tab'] ?? 'pending';

        $scope = fn ($q) => $user->isAdmin() ? $q : $q->whereIn('course_id', $user->moderatedCourseIds());

        $materials = $scope(Material::query())
            ->where('status', $tab)
            ->when($filters['matkul'] ?? null, fn ($q, $id) => $q->where('course_id', $id))
            ->with(['course', 'type', 'file', 'uploader', 'reviewer'])
            ->when($tab === 'pending', fn ($q) => $q->oldest(), fn ($q) => $q->latest('reviewed_at'))
            ->paginate(20)
            ->withQueryString();

        return view('moderation.queue', [
            'materials' => $materials,
            'tab' => $tab,
            'tabs' => self::TABS,
            'filters' => $filters,
            'counts' => $scope(Material::query())->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'courses' => $user->isAdmin() ? Course::ordered()->get() : $user->moderatedCourses()->ordered()->get(),
        ]);
    }

    public function approve(Request $request, Material $material): RedirectResponse
    {
        $this->authorize('moderate', $material);

        $material->update([
            'status' => Material::STATUS_APPROVED,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'reject_reason' => null,
        ]);

        ActivityLogger::log('material.approved', "Menyetujui materi \"{$material->title}\"", $material);
        Notifier::send($material->uploader_id, 'material_approved',
            "Materi \"{$material->title}\" disetujui dan sudah tampil di katalog.",
            route('materials.show', $material, false));

        return back()->with('status', "\"{$material->title}\" disetujui.");
    }

    public function reject(Request $request, Material $material): RedirectResponse
    {
        $this->authorize('moderate', $material);

        $data = $request->validateWithBag('reject'.$material->id, [
            'reject_reason' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $material->update([
            'status' => Material::STATUS_REJECTED,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'reject_reason' => $data['reject_reason'],
        ]);

        ActivityLogger::log('material.rejected', "Menolak materi \"{$material->title}\"", $material, ['alasan' => $data['reject_reason']]);
        Notifier::send($material->uploader_id, 'material_rejected',
            "Materi \"{$material->title}\" ditolak: {$data['reject_reason']}",
            route('materials.show', $material, false));

        return back()->with('status', "\"{$material->title}\" ditolak. Pengunggah mendapat alasan penolakan.");
    }

    public function hide(Request $request, Material $material): RedirectResponse
    {
        $this->authorize('moderate', $material);

        $data = $request->validate(['reason' => ['nullable', 'string', 'max:500']]);

        $material->update([
            'status' => Material::STATUS_HIDDEN,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        ActivityLogger::log('material.hidden', "Menyembunyikan materi \"{$material->title}\"", $material, array_filter(['alasan' => $data['reason'] ?? null]));
        Notifier::send($material->uploader_id, 'material_hidden',
            "Materi \"{$material->title}\" disembunyikan sementara".(! empty($data['reason']) ? ": {$data['reason']}" : '.'),
            route('materials.show', $material, false));

        return back()->with('status', "\"{$material->title}\" disembunyikan dari katalog.");
    }

    public function unhide(Request $request, Material $material): RedirectResponse
    {
        $this->authorize('moderate', $material);

        $material->update([
            'status' => Material::STATUS_APPROVED,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        ActivityLogger::log('material.unhidden', "Menampilkan kembali materi \"{$material->title}\"", $material);
        Notifier::send($material->uploader_id, 'material_approved',
            "Materi \"{$material->title}\" kembali tampil di katalog.",
            route('materials.show', $material, false));

        return back()->with('status', "\"{$material->title}\" tampil lagi di katalog.");
    }
}
