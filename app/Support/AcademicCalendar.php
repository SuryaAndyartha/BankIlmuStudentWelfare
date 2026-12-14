<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Kalender akademik ITS: semester gasal mulai Agustus, genap mulai Februari.
 */
class AcademicCalendar
{
    public static function semesterFor(int $angkatan, ?CarbonInterface $now = null): int
    {
        $now ??= Carbon::now();
        $year = (int) $now->year;
        $month = (int) $now->month;

        if ($month >= 8) {
            $semester = ($year - $angkatan) * 2 + 1;
        } elseif ($month >= 2) {
            $semester = ($year - 1 - $angkatan) * 2 + 2;
        } else {
            // Januari masih bagian dari semester gasal tahun sebelumnya.
            $semester = ($year - 1 - $angkatan) * 2 + 1;
        }

        return max(1, min(8, $semester));
    }

    /**
     * Tahun ajaran berjalan, contoh "2026/2027".
     */
    public static function currentAcademicYear(?CarbonInterface $now = null): string
    {
        $now ??= Carbon::now();
        $start = $now->month >= 8 ? $now->year : $now->year - 1;

        return $start.'/'.($start + 1);
    }

    /**
     * Periode sertifikat, contoh "2026/2027 Gasal".
     */
    public static function currentPeriod(?CarbonInterface $now = null): string
    {
        $now ??= Carbon::now();
        $term = ($now->month >= 8 || $now->month === 1) ? 'Gasal' : 'Genap';

        return static::currentAcademicYear($now).' '.$term;
    }

    /**
     * Daftar tahun ajaran untuk pilihan formulir (terbaru dulu).
     *
     * @return array<int, string>
     */
    public static function academicYearOptions(int $count = 6): array
    {
        $start = (int) explode('/', static::currentAcademicYear())[0];

        return array_map(fn ($i) => ($start - $i).'/'.($start - $i + 1), range(0, $count - 1));
    }
}
