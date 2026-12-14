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
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return $user->isStaff() ? $this->staff($user) : $this->student($user);
    }

    private function staff(User $user): View
    {
        $courseIds = $user->isAdmin() ? null : $user->moderatedCourseIds();
        $scope = fn ($q) => $courseIds === null ? $q : $q->whereIn('course_id', $courseIds);

        $statusCounts = $scope(Material::query())
            ->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        // Unduhan per bulan, 12 bulan terakhir.
        $start = Carbon::now()->startOfMonth()->subMonths(11);
        $ym = Sql::yearMonth('downloads.created_at');
        $perMonth = Download::query()
            ->when($courseIds !== null, fn ($q) => $q->whereHas('material', fn ($m) => $m->whereIn('course_id', $courseIds)))
            ->where('downloads.created_at', '>=', $start)
            ->selectRaw("{$ym} as ym, COUNT(*) as total")
            ->groupBy('ym')
            ->pluck('total', 'ym');
        $months = collect(range(0, 11))->map(fn ($i) => $start->copy()->addMonths($i));
        $downloadsChart = [
            'labels' => $months->map(fn ($m) => $m->translatedFormat('M y'))->all(),
            'data' => $months->map(fn ($m) => (int) ($perMonth[$m->format('Y-m')] ?? 0))->all(),
        ];

        // Materi disetujui per semester.
        $perSemester = Course::query()
            ->join('materials', 'materials.course_id', '=', 'courses.id')
            ->where('materials.status', Material::STATUS_APPROVED)
            ->whereNull('materials.deleted_at')
            ->when($courseIds !== null, fn ($q) => $q->whereIn('courses.id', $courseIds))
            ->groupBy('courses.semester')
            ->selectRaw('courses.semester, COUNT(*) as total')
            ->pluck('total', 'semester');
        $semesterChart = [
            'labels' => array_map(fn ($s) => "Smt {$s}", range(1, 8)),
            'data' => array_map(fn ($s) => (int) ($perSemester[$s] ?? 0), range(1, 8)),
        ];

        $statusChart = [
            'labels' => array_values(Material::STATUSES),
            'data' => array_map(fn ($s) => (int) ($statusCounts[$s] ?? 0), array_keys(Material::STATUSES)),
        ];

        $thisMonth = Download::query()
            ->when($courseIds !== null, fn ($q) => $q->whereHas('material', fn ($m) => $m->whereIn('course_id', $courseIds)))
            ->where('created_at', '>=', Carbon::now()->startOfMonth())->count();

        return view('dashboard.staff', [
            'user' => $user,
            'stats' => [
                'approved' => (int) ($statusCounts[Material::STATUS_APPROVED] ?? 0),
                'pending' => (int) ($statusCounts[Material::STATUS_PENDING] ?? 0),
                'reports' => MaterialReport::where('status', 'open')->whereHas('material', $scope)->count(),
                'downloadsMonth' => $thisMonth,
                'students' => User::whereNotNull('nrp')->count(),
                'requests' => MaterialRequest::where('status', 'open')
                    ->when($courseIds !== null, fn ($q) => $q->whereIn('course_id', $courseIds))->count(),
            ],
            'charts' => [
                'downloads' => $downloadsChart,
                'semester' => $semesterChart,
                'status' => $statusChart,
            ],
            'pendingList' => $scope(Material::where('status', Material::STATUS_PENDING))
                ->with(['course', 'uploader', 'type'])->oldest()->take(6)->get(),
            'activity' => ActivityLog::with('user')
                ->whereIn('action', ['material.approved', 'material.rejected', 'material.hidden', 'material.uploaded', 'report.handled', 'request.fulfilled'])
                ->latest('created_at')->take(8)->get(),
            'topCourses' => Course::query()
                ->when($courseIds !== null, fn ($q) => $q->whereIn('id', $courseIds))
                ->withSum(['approvedMaterials as downloads' => fn ($q) => $q], 'download_count')
                ->orderByDesc('downloads')->take(5)->get(),
        ]);
    }

    private function student(User $user): View
    {
        $semester = $user->currentSemester();

        $recommended = $semester
            ? Material::approved()
                ->whereHas('course', fn ($q) => $q->where('semester', $semester)->forProgram($user->program_code))
                ->with(['course', 'type', 'file'])
                ->withAvg('reviews', 'rating')
                ->orderByDesc('download_count')
                ->take(6)
                ->get()
            : collect();

        $myCounts = $user->materials()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('dashboard.student', [
            'user' => $user,
            'semester' => $semester,
            'recommended' => $recommended,
            'semesterCourses' => $semester ? Course::where('semester', $semester)->forProgram($user->program_code)->withCount('approvedMaterials')->orderBy('name')->get() : collect(),
            'myCounts' => $myCounts,
            'downloadsReceived' => (int) $user->materials()->sum('download_count'),
            'notifications' => $user->appNotifications()->latest()->take(5)->get(),
            'bookmarks' => $user->bookmarks()->with(['course', 'type'])->orderByPivot('created_at', 'desc')->take(4)->get(),
            'trendingRequests' => MaterialRequest::where('status', 'open')
                ->withCount('votes')->with('course')->orderByDesc('votes_count')->take(4)->get(),
        ]);
    }
}
