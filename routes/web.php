<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MaterialFileController;
use App\Http\Controllers\MaterialReportController;
use App\Http\Controllers\MaterialRequestController;
use App\Http\Controllers\Moderation;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware(['auth', 'active', 'verified.optional'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profil/privasi', [ProfileController::class, 'updatePrivacy'])->name('profile.privacy');

    // Katalog & materi
    Route::get('/materi', [MaterialController::class, 'index'])->name('materials.index');
    Route::get('/materi/unggah', [MaterialController::class, 'create'])->name('materials.create');
    Route::post('/materi', [MaterialController::class, 'store'])->name('materials.store');
    Route::get('/materi-saya', [MaterialController::class, 'mine'])->name('materials.mine');
    Route::get('/materi/{material}', [MaterialController::class, 'show'])->name('materials.show');
    Route::get('/materi/{material}/ubah', [MaterialController::class, 'edit'])->name('materials.edit');
    Route::put('/materi/{material}', [MaterialController::class, 'update'])->name('materials.update');
    Route::delete('/materi/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');

    // Berkas: hanya lewat controller yang mengecek login + hak akses
    Route::get('/materi/{material}/pratinjau', [MaterialFileController::class, 'preview'])->name('materials.preview');
    Route::get('/materi/{material}/unduh', [MaterialFileController::class, 'download'])->name('materials.download');

    // Interaksi
    Route::get('/tersimpan', [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/materi/{material}/simpan', [BookmarkController::class, 'toggle'])->name('bookmarks.toggle');
    Route::post('/materi/{material}/ulasan', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/ulasan/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::post('/materi/{material}/laporkan', [MaterialReportController::class, 'store'])->name('material-reports.store');

    // Permintaan materi
    Route::get('/permintaan', [MaterialRequestController::class, 'index'])->name('requests.index');
    Route::post('/permintaan', [MaterialRequestController::class, 'store'])->name('requests.store');
    Route::get('/permintaan/{materialRequest}', [MaterialRequestController::class, 'show'])->name('requests.show');
    Route::post('/permintaan/{materialRequest}/dukung', [MaterialRequestController::class, 'vote'])->name('requests.vote');
    Route::post('/permintaan/{materialRequest}/penuhi', [MaterialRequestController::class, 'fulfill'])->name('requests.fulfill');
    Route::post('/permintaan/{materialRequest}/tutup', [MaterialRequestController::class, 'close'])->name('requests.close');

    // Notifikasi
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/{notification}/buka', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'readAll'])->name('notifications.read-all');

    // Kontributor & sertifikat
    Route::get('/kontributor', LeaderboardController::class)->name('leaderboard');
    Route::get('/sertifikat', [CertificateController::class, 'mine'])->name('certificates.mine');
    Route::get('/sertifikat/{certificate}/unduh', [CertificateController::class, 'download'])->name('certificates.download');

    // Moderasi: admin + moderator (dibatasi per mata kuliah lewat policy)
    Route::middleware('role:admin,moderator')->prefix('moderasi')->name('moderation.')->group(function () {
        Route::get('/', [Moderation\QueueController::class, 'index'])->name('queue');
        Route::post('/materi/{material}/setujui', [Moderation\QueueController::class, 'approve'])->name('approve');
        Route::post('/materi/{material}/tolak', [Moderation\QueueController::class, 'reject'])->name('reject');
        Route::post('/materi/{material}/sembunyikan', [Moderation\QueueController::class, 'hide'])->name('hide');
        Route::post('/materi/{material}/tampilkan', [Moderation\QueueController::class, 'unhide'])->name('unhide');

        Route::get('/laporan', [Moderation\ReportQueueController::class, 'index'])->name('reports');
        Route::post('/laporan/{report}', [Moderation\ReportQueueController::class, 'handle'])->name('reports.handle');
    });

    // Laporan PDF: admin (semua) + moderator (matkul yang ditugaskan)
    Route::middleware('role:admin,moderator')->group(function () {
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/{type}', [ReportController::class, 'show'])
            ->whereIn('type', ReportController::TYPES)
            ->name('reports.show');
    });

    // Admin Student Welfare
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/mata-kuliah/templat-impor', [Admin\CourseController::class, 'template'])->name('courses.template');
        Route::post('/mata-kuliah/impor', [Admin\CourseController::class, 'import'])->name('courses.import');
        Route::resource('mata-kuliah', Admin\CourseController::class)
            ->parameters(['mata-kuliah' => 'course'])->names('courses')->except('show');
        Route::resource('jenis-materi', Admin\MaterialTypeController::class)
            ->parameters(['jenis-materi' => 'materialType'])->names('types')->except('show');

        Route::get('/pengguna', [Admin\UserController::class, 'index'])->name('users.index');
        Route::get('/pengguna/{user}', [Admin\UserController::class, 'edit'])->name('users.edit');
        Route::put('/pengguna/{user}', [Admin\UserController::class, 'update'])->name('users.update');

        Route::get('/tempat-sampah', [Admin\TrashController::class, 'index'])->name('trash.index');
        Route::post('/tempat-sampah/{id}/pulihkan', [Admin\TrashController::class, 'restore'])->name('trash.restore');
        Route::delete('/tempat-sampah/{id}', [Admin\TrashController::class, 'destroy'])->name('trash.destroy');

        Route::get('/sertifikat', [CertificateController::class, 'index'])->name('certificates.index');
        Route::post('/sertifikat', [CertificateController::class, 'issue'])->name('certificates.issue');

        Route::get('/log-aktivitas', Admin\ActivityLogController::class)->name('logs');
    });
});
