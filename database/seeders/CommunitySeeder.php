<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Material;
use App\Models\MaterialReport;
use App\Models\MaterialRequest;
use App\Models\MaterialType;
use App\Models\Role;
use App\Models\User;
use App\Support\AcademicCalendar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Permintaan materi + vote, laporan materi, notifikasi, log aktivitas, dan sertifikat.
 */
class CommunitySeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(77);
        $now = Carbon::now();

        $students = User::where('role_id', Role::idFor(Role::STUDENT))->where('status', 'active')->get();
        $demo = User::where('email', DemoUserSeeder::email(DemoUserSeeder::DEMO_STUDENT_NRP))->first();
        $admin = User::where('email', config('bankilmu.seed_admin_email'))->first();
        $courses = Course::all()->keyBy('code');
        $types = MaterialType::all()->keyBy('slug');

        // ---- Permintaan materi ------------------------------------------
        $requests = [
            ['EF234405', 'soal-uts', 'Soal UTS PAA 2025/2026 beserta pembahasan', 'Terutama soal pemrograman dinamis, banyak yang bingung di bagian rekurensi.', 'open'],
            ['EF234303', 'pembahasan-soal', 'Pembahasan soal subnetting', 'Latihan subnetting VLSM dengan pembahasan langkahnya.', 'open'],
            ['EF234403', 'catatan-kuliah', 'Catatan lengkap Otomata pertemuan 8–14', 'Bagian mesin Turing dan decidability.', 'open'],
            ['EF234502', 'soal-uas', 'Soal UAS Keamanan Informasi', null, 'open'],
            ['EF234104', 'modul-praktikum', 'Modul praktikum SQL lanjut', 'Window function dan stored procedure.', 'open'],
            ['EF234406', 'pembahasan-soal', 'Pembahasan kuis backpropagation', null, 'open'],
            ['EF234201', 'pembahasan-soal', 'Pembahasan soal pohon AVL', 'Rotasi ganda masih membingungkan.', 'fulfilled'],
            ['EF234501', 'modul-praktikum', 'Contoh proyek Laravel untuk PBKK', 'Yang sudah pakai autentikasi dan role.', 'fulfilled'],
            ['EF234302', 'soal-uts', 'Soal UTS PBO tahun lalu', null, 'fulfilled'],
            ['UG234911', 'rangkuman', 'Rangkuman Pancasila', 'Untuk persiapan UAS.', 'closed'],
        ];

        foreach ($requests as $i => [$code, $typeSlug, $title, $desc, $status]) {
            $course = $courses[$code];
            $createdAt = $now->copy()->subDays(mt_rand(3, 120));
            $requester = $i === 0 && $demo ? $demo : $students[($i * 5) % $students->count()];

            $request = MaterialRequest::create([
                'user_id' => $requester->id,
                'course_id' => $course->id,
                'material_type_id' => $types[$typeSlug]->id ?? null,
                'title' => $title,
                'description' => $desc,
                'status' => $status,
            ]);

            if ($status === 'fulfilled') {
                $material = Material::approved()->where('course_id', $course->id)->first();
                $request->forceFill([
                    'fulfilled_material_id' => $material?->id,
                    'fulfilled_by' => $material?->uploader_id,
                    'fulfilled_at' => $createdAt->copy()->addDays(mt_rand(1, 10)),
                ]);
                AppNotification::insert([
                    'user_id' => $requester->id,
                    'type' => 'request_fulfilled',
                    'message' => "Permintaan \"{$title}\" sudah dipenuhi.",
                    'link' => $material ? '/materi/'.$material->id : null,
                    'read_at' => $now,
                    'created_at' => $request->fulfilled_at,
                    'updated_at' => $request->fulfilled_at,
                ]);
            }
            $request->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->saveQuietly();

            // Vote: permintaan terbuka di awal daftar paling banyak didukung.
            $voters = $students->shuffle()->take(max(0, 14 - $i * 2 + mt_rand(-2, 2)));
            foreach ($voters as $voter) {
                DB::table('request_votes')->insertOrIgnore([
                    'material_request_id' => $request->id,
                    'user_id' => $voter->id,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }
        }

        // ---- Laporan materi ---------------------------------------------
        $approved = Material::approved()->with('course.moderators')->orderBy('id')->get();
        $hidden = Material::where('status', Material::STATUS_HIDDEN)->with('course.moderators')->get();

        $reports = [
            [$approved[3], 'rusak', 'Halaman 2 kosong saat dibuka di HP.', 'open'],
            [$approved[10], 'salah_matkul', 'Isinya lebih cocok untuk Matematika Diskrit.', 'open'],
            [$approved[17], 'duplikat', 'Sama dengan materi lain di mata kuliah ini.', 'dismissed'],
        ];
        foreach ($hidden as $h) {
            $reports[] = [$h, 'rusak', 'Beberapa halaman terpotong.', 'resolved'];
        }

        foreach ($reports as $i => [$material, $reason, $details, $status]) {
            $handler = $material->course->moderators->first() ?? $admin;
            $at = $now->copy()->subDays(mt_rand(1, 30));
            MaterialReport::create([
                'material_id' => $material->id,
                'reporter_id' => $students[($i * 3 + 2) % $students->count()]->id,
                'reason' => $reason,
                'details' => $details,
                'status' => $status,
                'handled_by' => $status === 'open' ? null : $handler->id,
                'handled_at' => $status === 'open' ? null : $at->copy()->addHours(8),
                'resolution_note' => match ($status) {
                    'resolved' => 'Materi disembunyikan sampai pengunggah memperbaiki berkas.',
                    'dismissed' => 'Isi berbeda dari materi yang dimaksud, jadi materi tetap tayang.',
                    default => null,
                },
                'created_at' => $at,
                'updated_at' => $at,
            ]);
        }

        // ---- Notifikasi & log moderasi ----------------------------------
        $reviewed = Material::whereNotNull('reviewed_at')->with(['reviewer', 'uploader'])->get();
        $logs = [];
        $notes = [];
        foreach ($reviewed as $m) {
            $action = match ($m->status) {
                Material::STATUS_REJECTED => 'material.rejected',
                default => 'material.approved',
            };
            $logs[] = [
                'user_id' => $m->reviewed_by,
                'action' => $action,
                'subject_type' => $m->getMorphClass(),
                'subject_id' => $m->id,
                'description' => ($action === 'material.rejected' ? 'Menolak' : 'Menyetujui')." materi \"{$m->title}\"",
                'properties' => $m->reject_reason ? json_encode(['alasan' => $m->reject_reason]) : null,
                'ip_address' => '10.20.1.15',
                'created_at' => $m->reviewed_at,
            ];
            $notes[] = [
                'user_id' => $m->uploader_id,
                'type' => $action === 'material.rejected' ? 'material_rejected' : 'material_approved',
                'message' => $action === 'material.rejected'
                    ? "Materi \"{$m->title}\" ditolak: {$m->reject_reason}"
                    : "Materi \"{$m->title}\" disetujui dan sudah tampil di katalog.",
                'link' => '/materi/'.$m->id,
                'read_at' => $m->reviewed_at->lt($now->copy()->subDays(10)) ? $m->reviewed_at->copy()->addDay() : null,
                'created_at' => $m->reviewed_at,
                'updated_at' => $m->reviewed_at,
            ];
        }
        foreach (array_chunk($logs, 200) as $chunk) {
            ActivityLog::insert($chunk);
        }
        foreach (array_chunk($notes, 200) as $chunk) {
            AppNotification::insert($chunk);
        }

        // Moderator mendapat notifikasi untuk antrean yang masih pending.
        foreach (Material::where('status', Material::STATUS_PENDING)->with('course.moderators')->get() as $m) {
            foreach ($m->course->moderators as $mod) {
                AppNotification::insert([
                    'user_id' => $mod->id,
                    'type' => 'new_submission',
                    'message' => "Materi baru menunggu moderasi: \"{$m->title}\"",
                    'link' => '/moderasi',
                    'read_at' => null,
                    'created_at' => $m->created_at,
                    'updated_at' => $m->created_at,
                ]);
            }
        }

        // ---- Sertifikat periode sebelumnya ------------------------------
        $previous = AcademicCalendar::currentPeriod($now->copy()->subMonths(6));
        $top = User::withCount(['materials as approved_count' => fn ($q) => $q->where('status', Material::STATUS_APPROVED)])
            ->orderByDesc('approved_count')->take(2)->get();
        foreach ($top as $i => $user) {
            $issuedAt = $now->copy()->subMonths(5);
            Certificate::create([
                'user_id' => $user->id,
                'number' => sprintf('BI/%s/%03d', $issuedAt->format('Y'), $i + 1),
                'period' => $previous,
                'materials_count' => $user->approved_count,
                'downloads_count' => (int) $user->materials()->sum('download_count'),
                'issued_by' => $admin->id,
                'issued_at' => $issuedAt,
            ]);
            AppNotification::insert([
                'user_id' => $user->id,
                'type' => 'certificate_issued',
                'message' => "Sertifikat kontributor periode {$previous} sudah terbit.",
                'link' => '/sertifikat',
                'read_at' => $issuedAt->copy()->addDay(),
                'created_at' => $issuedAt,
                'updated_at' => $issuedAt,
            ]);
        }
    }
}
