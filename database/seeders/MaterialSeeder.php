<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Download;
use App\Models\Material;
use App\Models\MaterialType;
use App\Models\Review;
use App\Models\Role;
use App\Models\User;
use App\Support\MaterialStorage;
use Barryvdh\DomPDF\Facade\Pdf;
use Database\Seeders\Data\Curriculum;
use Database\Seeders\Data\People;
use Database\Seeders\Data\SampleContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MaterialSeeder extends Seeder
{
    /**
     * Rencana materi contoh: [kode matkul, slug jenis, tahun ajaran].
     * Sengaja tidak merata: matkul populer punya lebih banyak materi.
     */
    private const PLAN = [
        ['EF234101', 'catatan-kuliah', '2025/2026'], ['EF234101', 'soal-uts', '2024/2025'], ['EF234101', 'modul-praktikum', '2025/2026'],
        ['SM234101', 'rangkuman', '2025/2026'], ['SM234101', 'soal-uas', '2023/2024'],
        ['EF234102', 'slide', '2025/2026'],
        ['EF234201', 'catatan-kuliah', '2025/2026'], ['EF234201', 'soal-uts', '2025/2026'], ['EF234201', 'pembahasan-soal', '2025/2026'], ['EF234201', 'modul-praktikum', '2024/2025'],
        ['EF234305', 'rangkuman', '2024/2025'], ['EF234305', 'soal-uas', '2024/2025'],
        ['EF234203', 'slide', '2025/2026'],
        ['SM234201', 'tugas-dan-kuis', '2025/2026'],
        ['EF234302', 'catatan-kuliah', '2025/2026'], ['EF234302', 'modul-praktikum', '2025/2026'], ['EF234302', 'soal-uts', '2024/2025'],
        ['EF234104', 'slide', '2025/2026'], ['EF234104', 'soal-uas', '2024/2025'], ['EF234104', 'pembahasan-soal', '2024/2025'],
        ['EF234202', 'rangkuman', '2025/2026'], ['EF234202', 'soal-uts', '2023/2024'],
        ['EF234103', 'tugas-dan-kuis', '2025/2026'],
        ['EF234402', 'catatan-kuliah', '2024/2025'],
        ['EF234405', 'pembahasan-soal', '2025/2026'], ['EF234405', 'soal-uas', '2024/2025'], ['EF234405', 'catatan-kuliah', '2025/2026'],
        ['EF234303', 'slide', '2025/2026'], ['EF234303', 'modul-praktikum', '2025/2026'],
        ['EF234301', 'modul-praktikum', '2025/2026'], ['EF234301', 'tugas-dan-kuis', '2024/2025'],
        ['EF234403', 'rangkuman', '2024/2025'],
        ['EF234204', 'soal-uts', '2025/2026'],
        ['EF234501', 'catatan-kuliah', '2026/2027'], ['EF234501', 'modul-praktikum', '2026/2027'], ['EF234501', 'soal-uts', '2025/2026'],
        ['ER234307', 'slide', '2025/2026'], ['ER234307', 'rangkuman', '2025/2026'],
        ['EK234201', 'soal-uas', '2025/2026'],
        ['EF234404', 'tugas-dan-kuis', '2025/2026'],
        ['EF234502', 'catatan-kuliah', '2025/2026'],
        ['EF234504', 'slide', '2024/2025'],
        ['EF234406', 'rangkuman', '2025/2026'], ['EF234406', 'soal-uts', '2025/2026'],
        ['EF234704', 'modul-praktikum', '2025/2026'],
        ['EF234601', 'catatan-kuliah', '2024/2025'],
        ['EF234602', 'slide', '2025/2026'],
        ['EF234518', 'tugas-dan-kuis', '2025/2026'],
        ['EF234702', 'rangkuman', '2025/2026'],
        ['EF234712', 'slide', '2024/2025'],
        ['EF234801', 'catatan-kuliah', '2025/2026'],
        ['EF234701', 'rangkuman', '2024/2025'],
        // Rekayasa Perangkat Lunak
        ['ER234402', 'catatan-kuliah', '2025/2026'], ['ER234201', 'slide', '2025/2026'],
        ['ER234502', 'soal-uts', '2025/2026'], ['ER234502', 'pembahasan-soal', '2025/2026'],
        ['ER234601', 'modul-praktikum', '2026/2027'],
        // Rekayasa Kecerdasan Artifisial (prodi baru, materi mulai 2025/2026)
        ['EA234102', 'modul-praktikum', '2025/2026'], ['EA234304', 'catatan-kuliah', '2025/2026'],
        ['EA234304', 'soal-uas', '2025/2026'], ['EA234405', 'rangkuman', '2026/2027'],
        ['EA234501', 'slide', '2026/2027'],
    ];

    /** Materi besar yang dibagikan sebagai link Google Drive (link contoh, bukan berkas nyata). */
    private const DRIVE = [
        ['EF234104', 'slide', '2025/2026', 'Rekaman dan slide lengkap Sistem Basis Data'],
        ['EF234406', 'modul-praktikum', '2025/2026', 'Dataset dan notebook praktikum Pembelajaran Mesin'],
        ['EF234504', 'modul-praktikum', '2025/2026', 'Aset proyek akhir Grafika Komputer'],
        ['EF234801', 'rangkuman', '2025/2026', 'Kumpulan template dan contoh buku Tugas Akhir'],
    ];

    public function run(): void
    {
        mt_srand(20251214);

        $courses = Course::all()->keyBy('code');
        $types = MaterialType::all()->keyBy('slug');
        $topics = collect(Curriculum::courses())->mapWithKeys(fn ($c) => [$c[0] => $c[5]]);
        $lecturers = People::lecturers();

        $studentRole = Role::idFor(Role::STUDENT);
        $students = User::where('role_id', $studentRole)->where('status', 'active')->orderBy('id')->get();
        $demo = User::where('email', DemoUserSeeder::email(DemoUserSeeder::DEMO_STUDENT_NRP))->first();
        // Beberapa kontributor aktif supaya leaderboard terasa hidup.
        $heavy = $students->filter(fn ($u) => $u->id !== $demo?->id)->take(5)->values();
        $admin = User::where('email', config('bankilmu.seed_admin_email'))->first();

        $now = Carbon::now();
        $statusPlan = $this->statusPlan(count(self::PLAN));
        $created = collect();

        foreach (self::PLAN as $i => [$code, $typeSlug, $year]) {
            $course = $courses[$code];
            $type = $types[$typeSlug];
            $uploader = $this->pickUploader($i, $course, $demo, $heavy, $students);
            $status = $statusPlan[$i];

            // Materi pending dibuat baru-baru ini; sisanya tersebar 12 bulan.
            $createdAt = $status === Material::STATUS_PENDING
                ? $now->copy()->subDays(mt_rand(0, 6))->subHours(mt_rand(1, 20))
                : $now->copy()->subDays(mt_rand(14, 360))->setTime(mt_rand(7, 22), mt_rand(0, 59));

            $title = $this->title($type->name, $course->name, $topics[$code], $year, $i);

            $material = Material::create([
                'course_id' => $course->id,
                'material_type_id' => $type->id,
                'uploader_id' => $uploader->id,
                'title' => $title,
                'description' => $this->description($type->slug, $course->name, $topics[$code]),
                'academic_year' => $year,
                'lecturer' => $lecturers[$i % count($lecturers)],
                'status' => $status,
            ]);
            $material->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->saveQuietly();

            $pdf = Pdf::loadView('pdf.sample-material', [
                'material' => $material,
                'course' => $course,
                'type' => $type,
                'uploader' => $uploader,
                'sections' => SampleContent::sections($type->slug, $course->name, $topics[$code]),
                'landscape' => $type->slug === 'slide',
            ])->setPaper('a4', $type->slug === 'slide' ? 'landscape' : 'portrait');

            $fileName = Str::slug(Str::limit($title, 60, '')).'.pdf';
            $material->files()->create(MaterialStorage::storeContents($pdf->output(), $fileName, 'application/pdf'));
            unset($pdf);
            gc_collect_cycles();

            $this->review($material, $status, $createdAt, $admin);
            $created->push($material);
        }

        foreach (self::DRIVE as $i => [$code, $typeSlug, $year, $title]) {
            $course = $courses[$code];
            $createdAt = $now->copy()->subDays(mt_rand(20, 200));
            $material = Material::create([
                'course_id' => $course->id,
                'material_type_id' => $types[$typeSlug]->id,
                'uploader_id' => $this->pickUploader($i + 1, $course, null, $heavy, $students)->id,
                'title' => $title,
                'description' => 'Ukuran berkas melebihi batas unggah, jadi dibagikan lewat Google Drive. Link ini contoh untuk demo.',
                'academic_year' => $year,
                'lecturer' => $lecturers[($i + 2) % count($lecturers)],
                'status' => Material::STATUS_APPROVED,
            ]);
            $material->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->saveQuietly();
            $material->files()->create([
                'original_name' => $title,
                'external_url' => 'https://drive.google.com/drive/folders/contoh-bank-ilmu-'.($i + 1),
            ]);
            $this->review($material, Material::STATUS_APPROVED, $createdAt, $admin);
            $created->push($material);
        }

        $this->seedEngagement($created, $students);
    }

    /**
     * @return array<int, string>
     */
    private function statusPlan(int $count): array
    {
        $plan = array_fill(0, $count, Material::STATUS_APPROVED);
        foreach ([33, 34, 7, 41, 50] as $i) {
            $plan[$i] = Material::STATUS_PENDING;
        }
        foreach ([12, 29, 45] as $i) {
            $plan[$i] = Material::STATUS_REJECTED;
        }
        foreach ([22, 38] as $i) {
            $plan[$i] = Material::STATUS_HIDDEN;
        }

        return $plan;
    }

    private function pickUploader(int $i, Course $course, ?User $demo, $heavy, $students): User
    {
        if ($demo && in_array($i, [0, 7, 14, 24, 33], true)) {
            return $demo;
        }
        // Materi mata kuliah prodi diunggah mahasiswa prodi itu; mata kuliah bersama oleh siapa saja.
        if ($course->program_code) {
            $heavy = $heavy->where('program_code', $course->program_code)->values();
            $students = $students->where('program_code', $course->program_code)->values();
        }
        if ($heavy->isNotEmpty() && $i % 3 !== 2) {
            return $heavy[$i % $heavy->count()];
        }

        return $students[($i * 7) % $students->count()];
    }

    private function title(string $type, string $course, array $topics, string $year, int $i): string
    {
        $topic = $topics[$i % count($topics)];

        return match ($type) {
            'Soal UTS', 'Soal UAS' => "{$type} {$course} {$year}",
            'Pembahasan Soal' => "Pembahasan soal {$course} {$year}",
            'Slide' => "Slide {$course}: {$topic}",
            'Modul Praktikum' => "Modul praktikum {$course}: {$topic}",
            'Tugas dan Kuis' => "Kumpulan kuis {$course}",
            'Rangkuman' => "Rangkuman {$course} untuk persiapan ujian",
            default => "Catatan {$course}: {$topic}",
        };
    }

    private function description(string $slug, string $course, array $topics): string
    {
        $list = implode(', ', array_map('lcfirst', $topics));

        return match ($slug) {
            'soal-uts', 'soal-uas' => "Soal ujian {$course} yang ditulis ulang dari ingatan peserta. Mencakup {$list}.",
            'pembahasan-soal' => "Pembahasan langkah demi langkah, disusun mahasiswa. Mencakup {$list}.",
            'modul-praktikum' => "Modul dan kerangka kode praktikum {$course}. Mencakup {$list}.",
            default => "Materi {$course} yang mencakup {$list}.",
        };
    }

    private function review(Material $material, string $status, Carbon $createdAt, ?User $admin): void
    {
        if ($status === Material::STATUS_PENDING) {
            return;
        }

        $moderator = $material->course->moderators()->first() ?? $admin;
        $reviewedAt = $createdAt->copy()->addHours(mt_rand(3, 60));

        $material->forceFill([
            'reviewed_by' => $moderator?->id,
            'reviewed_at' => $reviewedAt,
            'reject_reason' => $status === Material::STATUS_REJECTED
                ? collect([
                    'Berkas hanya berisi halaman sampul. Unggah ulang dengan isi lengkap.',
                    'Mata kuliah tidak sesuai. Materi ini milik mata kuliah lain.',
                    'Hasil pindaian terlalu buram untuk dibaca.',
                ])->random()
                : null,
        ])->saveQuietly();
    }

    private function seedEngagement($materials, $students): void
    {
        $now = Carbon::now();
        $comments = SampleContent::reviewComments();
        $downloads = [];

        foreach ($materials as $material) {
            if (! in_array($material->status, [Material::STATUS_APPROVED, Material::STATUS_HIDDEN], true)) {
                continue;
            }

            $fileId = $material->files()->value('id');
            $since = $material->created_at->copy()->addDay();
            $span = max(1, $since->diffInMinutes($now));
            // Popularitas: matkul semester awal lebih sering diunduh.
            $count = mt_rand(4, 18) + (9 - $material->course->semester) * mt_rand(1, 5);

            for ($d = 0; $d < $count; $d++) {
                $downloads[] = [
                    'material_id' => $material->id,
                    'material_file_id' => $fileId,
                    'user_id' => $students[mt_rand(0, $students->count() - 1)]->id,
                    'ip_address' => '10.20.'.mt_rand(0, 255).'.'.mt_rand(1, 254),
                    'created_at' => $since->copy()->addMinutes(mt_rand(0, (int) $span)),
                ];
            }
            $material->forceFill(['download_count' => $count])->saveQuietly();

            // Ulasan: 0–5 per materi, rating condong positif.
            $reviewers = $students->shuffle()->take(mt_rand(0, 5));
            foreach ($reviewers as $reviewer) {
                if ($reviewer->id === $material->uploader_id) {
                    continue;
                }
                $at = $since->copy()->addMinutes(mt_rand(0, (int) $span));
                Review::insert([
                    'material_id' => $material->id,
                    'user_id' => $reviewer->id,
                    'rating' => [3, 4, 4, 5, 5, 5, 2][mt_rand(0, 6)],
                    'comment' => $comments[mt_rand(0, count($comments) - 1)],
                    'created_at' => $at,
                    'updated_at' => $at,
                ]);
            }

            // Bookmark acak.
            foreach ($students->shuffle()->take(mt_rand(0, 4)) as $u) {
                DB::table('bookmarks')->insertOrIgnore([
                    'user_id' => $u->id, 'material_id' => $material->id,
                    'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }

        foreach (array_chunk($downloads, 500) as $chunk) {
            Download::insert($chunk);
        }
    }
}
