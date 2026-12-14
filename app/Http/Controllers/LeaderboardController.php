<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\User;
use App\Support\AcademicCalendar;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $period = $request->query('periode') === 'semua' ? 'semua' : 'tahun';
        $year = AcademicCalendar::currentAcademicYear();
        $since = now()->month >= 8 ? now()->setDate(now()->year, 8, 1)->startOfDay() : now()->setDate(now()->year - 1, 8, 1)->startOfDay();

        $filter = fn ($q) => $q->where('status', Material::STATUS_APPROVED)
            ->when($period === 'tahun', fn ($q) => $q->where('reviewed_at', '>=', $since));

        $contributors = User::query()
            ->where('hide_from_leaderboard', false)
            ->whereHas('materials', $filter)
            ->withCount(['materials as approved_count' => $filter])
            ->withSum(['materials as downloads_sum' => $filter], 'download_count')
            ->orderByDesc('approved_count')
            ->orderByDesc('downloads_sum')
            ->take(20)
            ->get();

        return view('leaderboard', [
            'contributors' => $contributors,
            'period' => $period,
            'year' => $year,
            'me' => $request->user(),
        ]);
    }
}
