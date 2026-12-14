<?php

namespace App\Actions\Fortify;

use App\Models\Role;
use App\Models\User;
use App\Rules\ItsStudentEmail;
use App\Support\ActivityLogger;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Registrasi mahasiswa: hanya email NRP@student.its.ac.id dari prodi HMTC yang diizinkan.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        $input['email'] = Str::lower(trim($input['email'] ?? ''));

        Validator::make($input, [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => [
                'required',
                'string',
                'max:255',
                new ItsStudentEmail,
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
        ], [], [
            'name' => 'nama lengkap',
            'email' => 'email ITS',
        ])->validate();

        $nrp = Str::before($input['email'], '@');

        $user = User::create(array_merge(User::parseNrp($nrp), [
            'role_id' => Role::idFor(Role::STUDENT),
            'name' => trim($input['name']),
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            // Bila verifikasi dimatikan (demo), akun langsung dianggap terverifikasi
            // sehingga email verifikasi tidak dikirim.
            'email_verified_at' => config('bankilmu.require_email_verification') ? null : now(),
        ]));

        ActivityLogger::log('user.registered', "Mendaftar sebagai mahasiswa ({$nrp})", $user, [], $user->id);

        return $user;
    }
}
