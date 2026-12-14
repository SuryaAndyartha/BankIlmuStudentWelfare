<?php

namespace App\Http\Controllers\Moderation;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MaterialReport;
use App\Support\ActivityLogger;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportQueueController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $tab = $request->query('tab') === 'selesai' ? 'selesai' : 'terbuka';

        $scope = fn ($q) => $user->isAdmin() ? $q : $q->whereIn('course_id', $user->moderatedCourseIds());

        $reports = MaterialReport::query()
            ->whereHas('material', $scope)
            ->when($tab === 'terbuka',
                fn ($q) => $q->where('status', 'open')->oldest(),
                fn ($q) => $q->where('status', '!=', 'open')->latest('handled_at'))
            ->with(['material.course', 'material.uploader', 'reporter', 'handler'])
            ->paginate(20)
            ->withQueryString();

        $openCount = MaterialReport::where('status', 'open')->whereHas('material', $scope)->count();

        return view('moderation.reports', compact('reports', 'tab', 'openCount'));
    }

    public function handle(Request $request, MaterialReport $report): RedirectResponse
    {
        $this->authorize('handle', $report);
        abort_unless($report->status === 'open', 422, 'Laporan ini sudah ditangani.');

        $data = $request->validateWithBag('report'.$report->id, [
            'action' => ['required', Rule::in(['hide', 'dismiss', 'resolve'])],
            'resolution_note' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'resolution_note.required' => 'Tulis catatan singkat untuk pelapor.',
        ]);

        $material = $report->material;

        if ($data['action'] === 'hide' && $material && $material->status !== Material::STATUS_HIDDEN) {
            $material->update([
                'status' => Material::STATUS_HIDDEN,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
            Notifier::send($material->uploader_id, 'material_hidden',
                "Materi \"{$material->title}\" disembunyikan sementara karena laporan: {$data['resolution_note']}",
                route('materials.show', $material, false));
        }

        $report->update([
            'status' => $data['action'] === 'dismiss' ? 'dismissed' : 'resolved',
            'handled_by' => $request->user()->id,
            'handled_at' => now(),
            'resolution_note' => $data['resolution_note'],
        ]);

        ActivityLogger::log('report.handled', "Menangani laporan materi \"{$material?->title}\" ({$report->status_label})", $report, [
            'tindakan' => $data['action'],
            'catatan' => $data['resolution_note'],
        ]);

        Notifier::send($report->reporter_id, 'report_handled',
            "Laporan Anda untuk \"{$material?->title}\" sudah ditangani: {$data['resolution_note']}",
            $material && ! $material->trashed() ? route('materials.show', $material, false) : null);

        return back()->with('status', 'Laporan ditangani.');
    }
}
