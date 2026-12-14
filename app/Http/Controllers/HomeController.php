<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route('materials.index');
        }

        $shelf = Course::query()
            ->join('materials', 'materials.course_id', '=', 'courses.id')
            ->where('materials.status', Material::STATUS_APPROVED)
            ->whereNull('materials.deleted_at')
            ->groupBy('courses.semester')
            ->selectRaw('courses.semester, COUNT(*) as total')
            ->pluck('total', 'semester');

        return view('home', [
            'shelf' => $shelf,
            'stats' => [
                'materials' => Material::approved()->count(),
                'courses' => Course::whereHas('approvedMaterials')->count(),
                'contributors' => User::whereHas('materials', fn ($q) => $q->approved())->count(),
            ],
            'latest' => Material::approved()->with(['course', 'type'])->latest('reviewed_at')->take(5)->get(),
        ]);
    }
}
