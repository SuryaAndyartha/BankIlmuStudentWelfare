<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\Download;
use App\Models\Material;
use App\Models\MaterialReport;
use App\Models\MaterialRequest;
use App\Models\User;
use App\Support\Sql;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Laporan PDF (Dompdf). Moderator hanya melihat data mata kuliah yang ditugaskan.
 */
class ReportController extends Controller
{
    public const TYPES = ['materi', 'unduhan', 'kontributor', 'permintaan', 'moderasi'];

    public const TITLES = [
        'materi' => 'Rekap materi per mata kuliah',
        'unduhan' => 'Statistik unduhan per periode',
        'kontributor' => 'Kontributor teraktif',
        'permintaan' => 'Status permintaan materi',
        'moderasi' => 'Log moderasi dan laporan materi',
    ];

    public function index(Request $request): View
    {
        return view('reports.index', [
            'titles' => self::TITLES,
            'scopeNote' => $request->user()->isAdmin()
                ? 'Mencakup semua mata kuliah.'
                : 'Hanya mencakup '.count($request->user()->moderatedCourseIds()).' mata kuliah yang Anda moderasi.',
            'defaultFrom' => now()->subMonths(5)->startOfMonth()->toDateString(),
            'defaultTo' => now()->toDateString(),
        ]);
    }

    public function show(Request $request, string $type): Response
    {
        $filters = $request->validate([
            'semester' => ['nullable', 'integer', 'between:1,8'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $user = $request->user();
        $courseIds = $user->isAdmin() ? null : $user->moderatedCourseIds();
        $from = Carbon::parse($filters['dari'] ?? now()->subMonths(5)->startOfMonth())->startOfDay();
        $to = Carbon::parse($filters['sampai'] ?? now())->endOfDay();

        $data = match ($type) {
            'materi' => $this->materials($courseIds, $filters['semester'] ?? null),
            'unduhan' => $this->downloads($courseIds, $from, $to),
            'kontributor' => $this->contributors($courseIds, $from, $to),
            'permintaan' => $this->requests($courseIds),
            'moderasi' => $this->moderation($courseIds, $from, $to),
        };

        $pdf = Pdf::loadView('pdf.reports.'.$type, $data + [
            'title' => self::TITLES[$type],
            'user' => $user,
            'scope' => $courseIds === null ? 'Semua mata kuliah' : count($courseIds).' mata kuliah yang dimoderasi',
            'from' => $from,
            'to' => $to,
            'filters' => $filters,
            'generatedAt' => now(),
        ])->setPaper('a4', $type === 'moderasi' ? 'landscape' : 'portrait');

        return $pdf->stream('laporan-'.$type.'-'.now()->format('Ymd').'.pdf');
    }

    private function materials(?array $courseIds, ?int $semester): array
    {
        $courses = Course::query()
            ->when($courseIds !== null, fn ($q) => $q->whereIn('id', $courseIds))
            ->when($semester, fn ($q, $s) => $q->where('semester', $s))
            ->withCount([
                'materials as approved_count' => fn ($q) => $q->where('status', Material::STATUS_APPROVED),
                'materials as pending_count' => fn ($q) => $q->where('status', Material::STATUS_PENDING),
                'materials as rejected_count' => fn ($q) => $q->where('status', Material::STATUS_REJECTED),
                'materials as hidden_count' => fn ($q) => $q->where('status', Material::STATUS_HIDDEN),
            ])
            ->withSum(['materials as downloads_sum' => fn ($q) => $q->where('status', Material::STATUS_APPROVED)], 'download_count')
            ->ordered()
            ->get();

        return ['courses' => $courses->groupBy('semester')];
    }

    private function downloads(?array $courseIds, Carbon $from, Carbon $to): array
    {
        $base = Download::query()
            ->whereBetween('downloads.created_at', [$from, $to])
            ->when($courseIds !== null, fn ($q) => $q->whereHas('material', fn ($m) => $m->whereIn('course_id', $courseIds)));

        $ym = Sql::yearMonth('downloads.created_at');
        $perMonth = (clone $base)->selectRaw("{$ym} as ym, COUNT(*) as total")->groupBy('ym')->orderBy('ym')->pluck('total', 'ym');

        $topMaterials = Material::withTrashed()
            ->with('course')
            ->whereIn('id', (clone $base)->select('material_id'))
            ->withCount(['downloads as period_downloads' => fn ($q) => $q->whereBetween('created_at', [$from, $to])])
            ->orderByDesc('period_downloads')
            ->take(15)
            ->get();

        return [
            'perMonth' => $perMonth,
            'total' => (clone $base)->count(),
            'uniqueUsers' => (clone $base)->distinct('user_id')->count('user_id'),
            'topMaterials' => $topMaterials,
        ];
    }

    private function contributors(?array $courseIds, Carbon $from, Carbon $to): array
    {
        $filter = fn ($q) => $q->where('status', Material::STATUS_APPROVED)
            ->whereBetween('reviewed_at', [$from, $to])
            ->when($courseIds !== null, fn ($m) => $m->whereIn('course_id', $courseIds));

        return [
            'contributors' => User::query()
                ->whereHas('materials', $filter)
                ->withCount(['materials as approved_count' => $filter])
                ->withSum(['materials as downloads_sum' => $filter], 'download_count')
                ->orderByDesc('approved_count')
                ->take(25)
                ->get(),
        ];
    }

    private function requests(?array $courseIds): array
    {
        return [
            'requests' => MaterialRequest::query()
                ->when($courseIds !== null, fn ($q) => $q->whereIn('course_id', $courseIds))
                ->with(['course', 'user', 'fulfilledMaterial'])
                ->withCount('votes')
                ->orderByRaw("CASE status WHEN 'open' THEN 0 WHEN 'fulfilled' THEN 1 ELSE 2 END")
                ->orderByDesc('votes_count')
                ->get(),
        ];
    }

    private function moderation(?array $courseIds, Carbon $from, Carbon $to): array
    {
        $materialIds = $courseIds === null ? null : Material::withTrashed()->whereIn('course_id', $courseIds)->pluck('id');

        return [
            'logs' => ActivityLog::query()
                ->with('user')
                ->whereIn('action', ['material.approved', 'material.rejected', 'material.hidden', 'material.unhidden', 'report.handled'])
                ->whereBetween('created_at', [$from, $to])
                ->when($materialIds !== null, fn ($q) => $q->where(function ($w) use ($materialIds, $courseIds) {
                    $w->where(fn ($m) => $m->where('subject_type', (new Material)->getMorphClass())->whereIn('subject_id', $materialIds))
                        ->orWhere(fn ($r) => $r->where('subject_type', (new MaterialReport)->getMorphClass())
                            ->whereIn('subject_id', MaterialReport::whereHas('material', fn ($m) => $m->whereIn('course_id', $courseIds))->select('id')));
                }))
                ->latest('created_at')
                ->get(),
            'reports' => MaterialReport::query()
                ->with(['material.course', 'reporter', 'handler'])
                ->where('status', '!=', 'open')
                ->whereBetween('handled_at', [$from, $to])
                ->when($courseIds !== null, fn ($q) => $q->whereHas('material', fn ($m) => $m->whereIn('course_id', $courseIds)))
                ->latest('handled_at')
                ->get(),
        ];
    }
}
