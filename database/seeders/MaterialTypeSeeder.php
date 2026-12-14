<?php

namespace Database\Seeders;

use App\Models\MaterialType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MaterialTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['Catatan Kuliah', 'journal-text', 'Catatan tulisan tangan atau ketikan dari pertemuan kelas'],
            ['Slide', 'easel', 'Bahan presentasi pertemuan kelas'],
            ['Soal UTS', 'pencil-square', 'Soal ujian tengah semester tahun lalu'],
            ['Soal UAS', 'pencil-square', 'Soal ujian akhir semester tahun lalu'],
            ['Pembahasan Soal', 'check2-square', 'Pembahasan atau kunci jawaban buatan mahasiswa'],
            ['Tugas dan Kuis', 'list-check', 'Soal tugas, kuis, dan latihan'],
            ['Modul Praktikum', 'terminal', 'Modul, petunjuk, dan kode praktikum'],
            ['Rangkuman', 'bookmark-star', 'Ringkasan materi untuk persiapan ujian'],
        ];

        foreach ($types as [$name, $icon, $description]) {
            MaterialType::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'icon' => $icon,
                'description' => $description,
            ]);
        }
    }
}
