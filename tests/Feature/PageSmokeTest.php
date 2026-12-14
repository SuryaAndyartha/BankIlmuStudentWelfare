<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Material;
use App\Models\MaterialRequest;
use App\Models\MaterialType;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Merender setiap halaman untuk tiap role dengan data seeder lengkap.
 */
class PageSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_halaman_publik(): void
    {
        $this->get('/')->assertOk()->assertSee('Belajar dari catatan kakak tingkat.');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/forgot-password')->assertOk();
    }

    public function test_halaman_mahasiswa(): void
    {
        $student = User::where('email', DemoUserSeeder::email(DemoUserSeeder::DEMO_STUDENT_NRP))->firstOrFail();
        $material = Material::approved()->firstOrFail();
        $request = MaterialRequest::firstOrFail();

        $urls = [
            '/dashboard', '/materi', '/materi?semester=2&urut=terpopuler', '/materi?q=struktur', '/materi?urut=rating',
            '/materi?prodi=5053', '/materi?prodi=semua&semester=1', '/materi/unggah', '/materi-saya', '/tersimpan', '/permintaan', '/permintaan?status=fulfilled',
            "/permintaan/{$request->id}", '/notifikasi', '/kontributor', '/kontributor?periode=semua', '/sertifikat', '/profil',
            "/materi/{$material->id}",
        ];
        foreach ($urls as $url) {
            $this->actingAs($student)->get($url)->assertOk();
        }
    }

    public function test_halaman_moderator(): void
    {
        $moderator = User::where('email', DemoUserSeeder::email(DemoUserSeeder::MODERATOR_LOWER_NRP))->firstOrFail();

        foreach (['/dashboard', '/moderasi', '/moderasi?tab=approved', '/moderasi?tab=rejected', '/moderasi/laporan', '/moderasi/laporan?tab=selesai', '/laporan'] as $url) {
            $this->actingAs($moderator)->get($url)->assertOk();
        }
    }

    public function test_halaman_admin(): void
    {
        $admin = User::where('email', config('bankilmu.seed_admin_email'))->firstOrFail();
        $course = Course::firstOrFail();
        $type = MaterialType::firstOrFail();
        $pending = Material::where('status', 'pending')->firstOrFail();

        $urls = [
            '/dashboard', '/admin/mata-kuliah', '/admin/mata-kuliah/tambah', "/admin/mata-kuliah/{$course->id}/ubah",
            '/admin/jenis-materi', '/admin/jenis-materi/tambah', "/admin/jenis-materi/{$type->id}/ubah",
            '/admin/mata-kuliah?prodi=bersama', '/admin/mata-kuliah?prodi=5054',
            '/admin/pengguna', '/admin/pengguna?prodi=5053', "/admin/pengguna/{$admin->id}", '/admin/tempat-sampah', '/admin/sertifikat', '/admin/log-aktivitas',
            "/materi/{$pending->id}", "/materi/{$pending->id}/ubah",
        ];
        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        $this->actingAs($admin)->get('/admin/mata-kuliah/templat-impor')->assertOk()->assertDownload('templat-impor-mata-kuliah.xlsx');
    }

    public function test_laporan_pdf_dan_sertifikat(): void
    {
        $admin = User::where('email', config('bankilmu.seed_admin_email'))->firstOrFail();

        foreach (['materi', 'unduhan', 'kontributor', 'permintaan', 'moderasi'] as $type) {
            $this->actingAs($admin)->get("/laporan/{$type}")->assertOk()->assertHeader('Content-Type', 'application/pdf');
        }

        $certificate = Certificate::firstOrFail();
        $this->actingAs($certificate->user)->get(route('certificates.download', $certificate))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->actingAs(User::where('email', DemoUserSeeder::email(DemoUserSeeder::DEMO_STUDENT_NRP))->firstOrFail())
            ->get(route('certificates.download', $certificate))->assertForbidden();
    }
}
