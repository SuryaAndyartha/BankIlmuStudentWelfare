<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use App\Models\MaterialRequest;
use App\Models\MaterialType;
use App\Models\RequestVote;
use App\Support\ActivityLogger;
use App\Support\Notifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaterialRequestController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(MaterialRequest::STATUSES))],
            'matkul' => ['nullable', 'integer'],
            'urut' => ['nullable', 'in:dukungan,terbaru'],
        ]);
        $status = $filters['status'] ?? 'open';

        $requests = MaterialRequest::query()
            ->with(['course', 'type', 'user', 'fulfilledMaterial'])
            ->withCount('votes')
            ->where('status', $status)
            ->when($filters['matkul'] ?? null, fn ($q, $id) => $q->where('course_id', $id))
            ->when(($filters['urut'] ?? 'dukungan') === 'dukungan',
                fn ($q) => $q->orderByDesc('votes_count')->latest(),
                fn ($q) => $q->latest())
            ->paginate(15)
            ->withQueryString();

        return view('requests.index', [
            'requests' => $requests,
            'status' => $status,
            'filters' => $filters,
            'counts' => MaterialRequest::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'courses' => Course::ordered()->get(),
            'types' => MaterialType::orderBy('name')->get(),
            'voted' => $request->user()->id
                ? RequestVote::where('user_id', $request->user()->id)->pluck('material_request_id')->all()
                : [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('request', [
            'course_id' => ['required', 'integer', Rule::exists('courses', 'id')],
            'material_type_id' => ['nullable', 'integer', Rule::exists('material_types', 'id')],
            'title' => ['required', 'string', 'min:8', 'max:160'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_anonymous' => ['nullable', 'boolean'],
        ]);

        $data['is_anonymous'] = $request->boolean('is_anonymous');
        $materialRequest = $request->user()->materialRequests()->create($data);
        ActivityLogger::log('request.created', "Mengajukan permintaan \"{$materialRequest->title}\"", $materialRequest);

        return redirect()->route('requests.show', $materialRequest)
            ->with('status', 'Permintaan diterbitkan. Ajak teman sekelas untuk mendukungnya.');
    }

    public function show(Request $request, MaterialRequest $materialRequest): View
    {
        $materialRequest->load(['course', 'type', 'user', 'fulfilledMaterial.type', 'fulfiller'])->loadCount('votes');

        return view('requests.show', [
            'req' => $materialRequest,
            'hasVoted' => $materialRequest->votes()->where('user_id', $request->user()->id)->exists(),
            'candidates' => $materialRequest->status === 'open'
                ? Material::approved()
                    ->where('course_id', $materialRequest->course_id)
                    ->with('type')
                    ->latest('reviewed_at')
                    ->get()
                : collect(),
        ]);
    }

    public function vote(Request $request, MaterialRequest $materialRequest): RedirectResponse
    {
        $this->authorize('vote', $materialRequest);

        $result = $materialRequest->voters()->toggle($request->user()->id);

        return back()->with('status', empty($result['attached']) ? 'Dukungan dibatalkan.' : 'Dukungan Anda tercatat.');
    }

    public function fulfill(Request $request, MaterialRequest $materialRequest): RedirectResponse
    {
        $this->authorize('fulfill', $materialRequest);

        $data = $request->validate([
            'material_id' => ['required', 'integer', Rule::exists('materials', 'id')
                ->where('course_id', $materialRequest->course_id)
                ->where('status', Material::STATUS_APPROVED)
                ->whereNull('deleted_at')],
        ], [
            'material_id.exists' => 'Pilih materi yang sudah disetujui dari mata kuliah yang sama.',
        ]);

        $materialRequest->update([
            'status' => 'fulfilled',
            'fulfilled_material_id' => $data['material_id'],
            'fulfilled_by' => $request->user()->id,
            'fulfilled_at' => now(),
        ]);

        ActivityLogger::log('request.fulfilled', "Memenuhi permintaan \"{$materialRequest->title}\"", $materialRequest);

        $recipients = $materialRequest->voters()->pluck('users.id')->push($materialRequest->user_id)
            ->reject(fn ($id) => $id === $request->user()->id);
        Notifier::send(
            $recipients,
            'request_fulfilled',
            "Permintaan \"{$materialRequest->title}\" sudah dipenuhi.",
            route('materials.show', $data['material_id'], false),
        );

        return redirect()->route('requests.show', $materialRequest)->with('status', 'Permintaan ditandai terpenuhi. Pengaju dan pendukung mendapat notifikasi.');
    }

    public function close(Request $request, MaterialRequest $materialRequest): RedirectResponse
    {
        $this->authorize('close', $materialRequest);

        $materialRequest->update(['status' => 'closed']);
        ActivityLogger::log('request.closed', "Menutup permintaan \"{$materialRequest->title}\"", $materialRequest);

        return redirect()->route('requests.show', $materialRequest)->with('status', 'Permintaan ditutup.');
    }
}
