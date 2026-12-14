<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    protected static int $sequence = 0;

    public function definition(): array
    {
        // Nomor urut 0500–0999: di atas 400 tidak dipakai mahasiswa sungguhan.
        $nrp = sprintf('502524%04d', 500 + (++static::$sequence % 500));

        return [
            'role_id' => fn () => Role::idFor(Role::STUDENT),
            'name' => 'Mahasiswa Uji '.static::$sequence,
            'email' => $nrp.'@'.config('bankilmu.email_domain'),
            'nrp' => $nrp,
            'program_code' => '5025',
            'angkatan' => 2024,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'status' => 'active',
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role_id' => Role::idFor(Role::ADMIN),
            'email' => 'admin'.Str::random(6).'@bankilmu.test',
            'nrp' => null,
            'program_code' => null,
            'angkatan' => null,
        ]);
    }

    /**
     * Mahasiswa prodi lain, misalnya ->program('5053') untuk RPL.
     */
    public function program(string $code): static
    {
        return $this->state(function (array $attributes) use ($code) {
            $nrp = $code.substr($attributes['nrp'], 4);

            return ['program_code' => $code, 'nrp' => $nrp, 'email' => $nrp.'@'.config('bankilmu.email_domain')];
        });
    }

    public function moderator(): static
    {
        return $this->state(fn () => ['role_id' => Role::idFor(Role::MODERATOR)]);
    }

    public function suspended(): static
    {
        return $this->state(fn () => ['status' => 'suspended']);
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }
}
