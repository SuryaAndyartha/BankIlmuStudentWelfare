<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Akun admin awal (data inti, ikut di-seed juga di instalasi sungguhan).
 * Email dan password diatur lewat SEED_ADMIN_EMAIL dan SEED_ADMIN_PASSWORD di .env.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('bankilmu.seed_admin_password') ?: config('bankilmu.seed_demo_password');

        User::updateOrCreate(['email' => config('bankilmu.seed_admin_email')], [
            'role_id' => Role::idFor(Role::ADMIN),
            'name' => 'Admin Student Welfare',
            'password' => Hash::make($password),
            'email_verified_at' => now(),
        ]);
    }
}
