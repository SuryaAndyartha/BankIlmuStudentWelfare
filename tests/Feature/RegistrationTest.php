<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function register(string $email): \Illuminate\Testing\TestResponse
    {
        return $this->post('/register', [
            'name' => 'Nadia Kirana',
            'email' => $email,
            'password' => 'rahasia-panjang-123',
            'password_confirmation' => 'rahasia-panjang-123',
        ]);
    }

    public function test_mahasiswa_departemen_5025_bisa_mendaftar_dan_nrp_diurai(): void
    {
        config(['bankilmu.require_email_verification' => false]);

        $this->register('5025241234@student.its.ac.id')->assertRedirect('/dashboard');

        $user = User::where('email', '5025241234@student.its.ac.id')->firstOrFail();
        $this->assertSame('5025241234', $user->nrp);
        $this->assertSame('5025', $user->program_code);
        $this->assertSame(2024, $user->angkatan);
        $this->assertTrue($user->isActive());
        $this->assertNotNull($user->email_verified_at, 'Verifikasi dimatikan: akun langsung terverifikasi.');
        $this->assertSame('mahasiswa', $user->role->name);
    }

    #[DataProvider('prodiHmtc')]
    public function test_ketiga_prodi_hmtc_bisa_mendaftar(string $nrp, string $program): void
    {
        config(['bankilmu.require_email_verification' => false]);

        $this->register("{$nrp}@student.its.ac.id")->assertSessionHasNoErrors();
        $this->assertSame($program, User::where('nrp', $nrp)->value('program_code'));
    }

    public static function prodiHmtc(): array
    {
        return [
            'Teknik Informatika' => ['5025230950', '5025'],
            'Rekayasa Perangkat Lunak' => ['5053230950', '5053'],
            'Rekayasa Kecerdasan Artifisial' => ['5054250950', '5054'],
        ];
    }

    public function test_prodi_yang_dimatikan_lewat_konfigurasi_ditolak(): void
    {
        config(['bankilmu.allowed_program_codes' => ['5025']]);

        $this->register('5053230950@student.its.ac.id')->assertSessionHasErrors('email');
    }

    public function test_verifikasi_email_wajib_bila_diaktifkan(): void
    {
        config(['bankilmu.require_email_verification' => true]);

        $this->register('5025241235@student.its.ac.id');
        $this->assertNull(User::where('nrp', '5025241235')->value('email_verified_at'));

        $this->get('/materi')->assertRedirect(route('verification.notice'));
    }

    #[DataProvider('emailTidakValid')]
    public function test_email_selain_nrp_its_departemen_ditolak(string $email): void
    {
        $this->register($email)->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 0);
    }

    public static function emailTidakValid(): array
    {
        return [
            'domain gmail' => ['5025241234@gmail.com'],
            'domain its.ac.id biasa' => ['5025241234@its.ac.id'],
            'prodi di luar HMTC' => ['5026241234@student.its.ac.id'],
            'nrp 9 digit' => ['502524123@student.its.ac.id'],
            'nrp 11 digit' => ['50252412345@student.its.ac.id'],
            'bukan angka' => ['nadia@student.its.ac.id'],
            'nomor urut 0000' => ['5025240000@student.its.ac.id'],
            'angkatan masa depan' => ['5025991234@student.its.ac.id'],
        ];
    }

    public function test_login_dibatasi_setelah_lima_kali_gagal(): void
    {
        $user = User::factory()->create();
        RateLimiter::clear(strtolower($user->email).'|127.0.0.1');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertStatus(429);
    }

    public function test_akun_ditangguhkan_tidak_bisa_masuk(): void
    {
        $user = User::factory()->suspended()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'Akun Anda ditangguhkan. Hubungi pengurus Student Welfare HMTC.']);
        $this->assertGuest();
    }

    public function test_akun_yang_ditangguhkan_saat_sesi_aktif_dikeluarkan(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/materi')->assertOk();

        $user->update(['status' => 'suspended']);
        $this->actingAs($user)->get('/materi')->assertRedirect('/login');
    }
}
