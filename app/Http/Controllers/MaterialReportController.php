<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MaterialReport;
use App\Models\Role;
use App\Models\User;
use App\Support\ActivityLogger;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaterialReportController extends Controller
{
    public function store(Request $request, Material $material): RedirectResponse
    {
        $this->authorize('report', $material);

        $data = $request->validate([
            'reason' => ['required', Rule::in(array_keys(config('bankilmu.report_reasons')))],
            'details' => ['nullable', 'string', 'max:1000', Rule::requiredIf($request->input('reason') === 'lainnya')],
        ]);

        $already = $material->reports()
            ->where('reporter_id', $request->user()->id)
            ->where('status', 'open')
            ->exists();
        if ($already) {
            return back()->with('status', 'Laporan Anda untuk materi ini masih ditinjau moderator.');
        }

        $report = MaterialReport::create($data + [
            'material_id' => $material->id,
            'reporter_id' => $request->user()->id,
        ]);

        ActivityLogger::log('report.created', "Melaporkan materi \"{$material->title}\"", $report);

        $mods = $material->course->moderators()->get();
        Notifier::send(
            $mods->isNotEmpty() ? $mods : User::where('role_id', Role::idFor(Role::ADMIN))->get(),
            'report_received',
            "Laporan baru untuk \"{$material->title}\": {$report->reason_label}",
            route('moderation.reports', [], false),
        );

        return back()->with('status', 'Terima kasih, laporan terkirim ke moderator mata kuliah.');
    }
}
