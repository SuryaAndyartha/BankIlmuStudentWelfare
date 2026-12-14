<?php

namespace App\Rules;

use App\Models\User;
use App\Support\Programs;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Email harus berbentuk NRP@student.its.ac.id dengan NRP 10 digit yang valid:
 * 4 digit kode prodi (harus ada di ALLOWED_PROGRAM_CODES), 2 digit angkatan, 4 digit nomor urut.
 */
class ItsStudentEmail implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $domain = preg_quote(config('bankilmu.email_domain'), '/');

        if (! is_string($value) || ! preg_match('/^(\d+)@'.$domain.'$/i', $value, $m)) {
            $fail('Gunakan email mahasiswa ITS dengan format NRP@'.config('bankilmu.email_domain').'.');

            return;
        }

        $parsed = User::parseNrp($m[1]);
        if ($parsed === null) {
            $fail('NRP harus 10 digit angka (4 digit kode prodi, 2 digit angkatan, 4 digit nomor urut).');

            return;
        }

        if (! in_array($parsed['program_code'], Programs::allowedCodes(), true)) {
            $fail('Pendaftaran hanya untuk mahasiswa '.Programs::sentence().' (NRP berawalan '.Programs::codeSentence().').');

            return;
        }

        $maxYear = (int) now()->format('Y');
        if ($parsed['angkatan'] < 2000 || $parsed['angkatan'] > $maxYear) {
            $fail('Angkatan pada NRP tidak valid.');

            return;
        }

        if (substr($m[1], 6) === '0000') {
            $fail('Nomor urut pada NRP tidak valid.');
        }
    }
}
