<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data inti selalu diisi: role, mata kuliah, jenis materi, akun admin (SEED_ADMIN_EMAIL).
     *
     * Data demo hanya bila SEED_DEMO_DATA=true (password: SEED_DEMO_PASSWORD):
     *  - 5025220902@student.its.ac.id   Moderator semester 1–4
     *  - 5053220903@student.its.ac.id   Moderator semester 5–8
     *  - 5025240901@student.its.ac.id   Mahasiswa demo (Teknik Informatika, angkatan 2024)
     *  - 24 mahasiswa fiktif IF/RPL/RKA, materi, unduhan, ulasan, permintaan, laporan, sertifikat
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CourseSeeder::class,
            MaterialTypeSeeder::class,
            AdminSeeder::class,
        ]);

        if (config('bankilmu.seed_demo_data')) {
            $this->call([
                DemoUserSeeder::class,
                MaterialSeeder::class,
                CommunitySeeder::class,
            ]);
        }
    }
}
