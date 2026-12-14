<?php

namespace App\Providers;

use App\Models\Material;
use App\Models\MaterialReport;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));
        Paginator::useBootstrapFive();
        Route::resourceVerbs(['create' => 'tambah', 'edit' => 'ubah']);

        Gate::define('admin', fn (User $user) => $user->isAdmin());
        Gate::define('staff', fn (User $user) => $user->isStaff());

        // Angka di navigasi: notifikasi belum dibaca + antrean moderasi.
        View::composer(['partials.nav', 'partials.staff-nav'], function ($view) {
            $user = auth()->user();
            if (! $user) {
                return;
            }

            $courseScope = fn ($q) => $user->isAdmin() ? $q : $q->whereIn('course_id', $user->moderatedCourseIds());

            $view->with([
                'navUnread' => $user->appNotifications()->unread()->count(),
                'navPending' => $user->isStaff()
                    ? $courseScope(Material::where('status', Material::STATUS_PENDING))->count()
                    : 0,
                'navReports' => $user->isStaff()
                    ? MaterialReport::where('status', 'open')
                        ->whereHas('material', $courseScope)
                        ->count()
                    : 0,
            ]);
        });
    }
}
