<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\Data\People;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Akun demo: moderator dan mahasiswa fiktif lintas prodi.
 *
 * Semua NRP demo memakai nomor urut 09xx. Nomor urut di atas 400 tidak dipakai mahasiswa
 * sungguhan, jadi akun demo tidak akan bentrok dengan NRP (dan inbox) milik orang lain.
 */
class DemoUserSeeder extends Seeder
{
    public const DEMO_STUDENT_NRP = '5025240901';

    public const MODERATOR_LOWER_NRP = '5025220902';

    public const MODERATOR_UPPER_NRP = '5053220903';

    /** Pola prodi mahasiswa demo: IF lebih banyak, lalu RPL dan RKA. */
    private const PROGRAM_PATTERN = ['5025', '5025', '5053', '5054'];

    public static function email(string $nrp): string
    {
        return $nrp.'@'.config('bankilmu.email_domain');
    }

    public function run(): void
    {
        $password = Hash::make(config('bankilmu.seed_demo_password'));

        $make = function (string $nrp, string $name, string $role) use ($password) {
            return User::updateOrCreate(['email' => self::email($nrp)], array_merge(User::parseNrp($nrp), [
                'role_id' => Role::idFor($role),
                'name' => $name,
                'password' => $password,
                'email_verified_at' => now(),
            ]));
        };

        // Moderator: pengurus Student Welfare, dibagi per rentang semester (semua prodi).
        $modLower = $make(self::MODERATOR_LOWER_NRP, 'Andini Puspitasari', Role::MODERATOR);
        $modUpper = $make(self::MODERATOR_UPPER_NRP, 'Galih Prakoso', Role::MODERATOR);
        $modLower->moderatedCourses()->sync(Course::where('semester', '<=', 4)->pluck('id'));
        $modUpper->moderatedCourses()->sync(Course::where('semester', '>', 4)->pluck('id'));

        // Akun demo mahasiswa untuk dosen/penguji.
        $make(self::DEMO_STUDENT_NRP, 'Mahasiswa Demo', Role::STUDENT);

        // Mahasiswa lain lintas prodi dan angkatan 2021–2026, nomor urut 0910 dst.
        $angkatan = [21, 22, 23, 23, 24, 24, 25, 25, 26, 22, 23, 24, 25, 21, 24, 23, 25, 22, 24, 26, 23, 25, 24, 22];
        $last = null;
        foreach (People::students() as $i => $name) {
            $program = self::PROGRAM_PATTERN[$i % count(self::PROGRAM_PATTERN)];
            $yy = $angkatan[$i % count($angkatan)];
            if ($program === '5054' && $yy < 24) {
                $yy = 24 + ($i % 3); // prodi RKA masih baru: angkatan 2024 ke atas
            }
            $nrp = sprintf('%s%02d%04d', $program, $yy, 910 + $i);
            $last = $make($nrp, $name, Role::STUDENT);
        }

        // Satu akun ditangguhkan, untuk menguji penolakan login.
        $last?->update(['status' => 'suspended']);
    }
}
