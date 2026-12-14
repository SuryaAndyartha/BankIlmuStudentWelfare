<?php

namespace Database\Seeders\Data;

/**
 * Isi dummy untuk PDF materi contoh. Semua teks buatan sendiri.
 */
class SampleContent
{
    /**
     * Susun bagian-bagian isi PDF berdasarkan jenis materi.
     *
     * @param  array<int, string>  $topics
     * @return array<int, array{heading: string, paragraphs: array<int, string>, bullets: array<int, string>, code?: string}>
     */
    public static function sections(string $typeSlug, string $courseName, array $topics): array
    {
        return match ($typeSlug) {
            'soal-uts', 'soal-uas', 'tugas-dan-kuis' => static::questions($typeSlug, $courseName, $topics),
            'pembahasan-soal' => static::solutions($courseName, $topics),
            'modul-praktikum' => static::lab($courseName, $topics),
            'slide' => static::slides($courseName, $topics),
            default => static::notes($courseName, $topics),
        };
    }

    private static function notes(string $course, array $topics): array
    {
        return array_map(fn ($t, $i) => [
            'heading' => ($i + 1).'. '.$t,
            'paragraphs' => [
                "Bagian ini merangkum pembahasan {$t} pada kuliah {$course}. Dosen memulai dengan definisi formal, lalu memberi contoh kecil yang dikerjakan bersama di papan tulis.",
                "Hal yang sering keliru saat ujian adalah menghafal rumus tanpa memahami syaratnya. Tulis dulu asumsi yang dipakai, baru terapkan langkah-langkahnya satu per satu.",
            ],
            'bullets' => [
                "Definisi dan notasi yang dipakai di kelas untuk {$t}",
                'Contoh soal yang dibahas di pertemuan dan variasinya',
                'Kaitan dengan materi sebelumnya dan sesudahnya',
            ],
        ], $topics, array_keys($topics));
    }

    private static function questions(string $slug, string $course, array $topics): array
    {
        $label = match ($slug) {
            'soal-uts' => 'Ujian Tengah Semester',
            'soal-uas' => 'Ujian Akhir Semester',
            default => 'Tugas dan Kuis',
        };

        $items = [];
        foreach ($topics as $i => $t) {
            $items[] = 'Jelaskan konsep '.lcfirst($t).' dengan bahasa Anda sendiri, lalu berikan satu contoh penerapannya. (15 poin)';
            $items[] = 'Kerjakan kasus berikut menggunakan '.lcfirst($t).'. Tuliskan setiap langkah dan alasan pemilihan langkah tersebut. (20 poin)';
        }

        return [[
            'heading' => "{$label} {$course}",
            'paragraphs' => [
                'Sifat ujian: tertutup. Waktu pengerjaan 100 menit. Kerjakan semua soal secara berurutan dan tuliskan nama serta NRP pada setiap lembar jawaban.',
            ],
            'bullets' => $items,
        ]];
    }

    private static function solutions(string $course, array $topics): array
    {
        return array_map(fn ($t, $i) => [
            'heading' => 'Soal '.($i + 1).': '.$t,
            'paragraphs' => [
                "Pembahasan ini disusun oleh mahasiswa, bukan kunci resmi dari dosen {$course}. Bandingkan dengan catatan kelas sebelum dipakai sebagai acuan.",
                'Langkah penyelesaian: identifikasi data yang diketahui, pilih pendekatan yang sesuai, lalu periksa kembali hasil akhirnya dengan contoh kecil.',
            ],
            'bullets' => [
                'Diketahui: kondisi awal dan batasan pada soal',
                'Ditanya: hasil akhir beserta pembuktiannya',
                'Jawaban: lihat uraian langkah di atas',
            ],
        ], $topics, array_keys($topics));
    }

    private static function lab(string $course, array $topics): array
    {
        return array_map(fn ($t, $i) => [
            'heading' => 'Percobaan '.($i + 1).': '.$t,
            'paragraphs' => [
                "Tujuan percobaan ini adalah mempraktikkan {$t} sesuai materi {$course}. Siapkan lingkungan kerja sebelum praktikum dimulai.",
            ],
            'bullets' => [
                'Unduh kerangka kode dari asisten praktikum',
                'Lengkapi fungsi yang ditandai TODO',
                'Jalankan pengujian dan catat hasilnya di laporan',
            ],
            'code' => "// Percobaan ".($i + 1)."\nfunction main() {\n    const data = bacaMasukan();\n    // TODO: terapkan {$t}\n    tampilkan(data);\n}",
        ], $topics, array_keys($topics));
    }

    private static function slides(string $course, array $topics): array
    {
        return array_map(fn ($t, $i) => [
            'heading' => $t,
            'paragraphs' => ["{$course}, pertemuan ".($i + 3)],
            'bullets' => [
                'Motivasi: masalah apa yang diselesaikan',
                'Konsep inti dan istilah penting',
                'Contoh dan latihan singkat di kelas',
            ],
        ], $topics, array_keys($topics));
    }

    /**
     * @return array<int, string>
     */
    public static function reviewComments(): array
    {
        return [
            'Rapi dan runtut, sangat membantu belajar sebelum UTS.',
            'Soalnya mirip dengan yang keluar tahun ini. Terima kasih!',
            'Pembahasannya jelas, cuma nomor terakhir kurang lengkap.',
            'Tulisannya kecil, tapi isinya lengkap.',
            'Cocok buat yang ketinggalan beberapa pertemuan.',
            'Bagus, tolong tambahkan bagian latihan juga.',
            null,
            null,
        ];
    }
}
