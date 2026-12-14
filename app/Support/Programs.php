<?php

namespace App\Support;

/**
 * Program studi anggota HMTC (dari config/bankilmu.php). Kode prodi = 4 digit pertama NRP.
 */
class Programs
{
    /**
     * Catatan: PHP menyimpan kunci "5025" sebagai integer. Bandingkan kode dengan (string) $code.
     *
     * @return array<int|string, array{name: string, short: string}>
     */
    public static function all(): array
    {
        return config('bankilmu.programs');
    }

    /** Prodi yang boleh mendaftar. @return array<int, string> */
    public static function allowedCodes(): array
    {
        return array_values(array_intersect(config('bankilmu.allowed_program_codes'), array_keys(self::all())));
    }

    public static function exists(?string $code): bool
    {
        return $code !== null && isset(self::all()[$code]);
    }

    public static function name(?string $code): ?string
    {
        return self::all()[$code]['name'] ?? null;
    }

    public static function short(?string $code): ?string
    {
        return self::all()[$code]['short'] ?? null;
    }

    /** "Teknik Informatika, Rekayasa Perangkat Lunak, dan Rekayasa Kecerdasan Artifisial" */
    public static function sentence(?array $codes = null): string
    {
        $names = array_map(fn ($c) => self::name($c), $codes ?? self::allowedCodes());
        $last = array_pop($names);

        return $names ? implode(', ', $names).', dan '.$last : (string) $last;
    }

    /** "5025, 5053, atau 5054" */
    public static function codeSentence(): string
    {
        $codes = self::allowedCodes();
        $last = array_pop($codes);

        return $codes ? implode(', ', $codes).', atau '.$last : (string) $last;
    }
}
