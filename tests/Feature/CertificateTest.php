<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Material;
use App\Models\User;
use App\Support\AcademicCalendar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CertificateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_menerbitkan_sertifikat_dan_pemilik_bisa_mengunduh_pdf(): void
    {
        $admin = User::factory()->admin()->create();
        $contributor = User::factory()->create(['name' => 'Budi Kontributor']);
        $otherStudent = User::factory()->create();

        Material::factory()->count(3)->create([
            'uploader_id' => $contributor->id,
            'download_count' => 10,
        ]);

        $this->actingAs($admin)->post(route('admin.certificates.issue'), [
            'user_id' => $contributor->id,
        ])->assertRedirect()->assertSessionHas('status');

        $cert = Certificate::firstOrFail();
        $this->assertSame($contributor->id, $cert->user_id);
        $this->assertSame(sprintf('BI/%s/001', now()->year), $cert->number);
        $this->assertSame(AcademicCalendar::currentPeriod(), $cert->period);
        $this->assertSame(3, $cert->materials_count);
        $this->assertSame(30, $cert->downloads_count);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $contributor->id,
            'type' => 'certificate_issued',
        ]);

        // Halaman Sertifikat saya menampilkan nomor sertifikat.
        $this->actingAs($contributor)->get(route('certificates.mine'))
            ->assertOk()
            ->assertSee($cert->number);

        // Pemilik & admin bisa mengunduh PDF; mahasiswa lain ditolak.
        $pdfResponse = $this->actingAs($contributor)->get(route('certificates.download', $cert));
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());

        $this->actingAs($admin)->get(route('certificates.download', $cert))->assertOk();
        $this->actingAs($otherStudent)->get(route('certificates.download', $cert))->assertForbidden();
    }

    public function test_sertifikat_ditolak_bila_materi_kurang_atau_sudah_terbit_di_periode_sama(): void
    {
        $admin = User::factory()->admin()->create();
        $underMin = User::factory()->create();
        Material::factory()->count(2)->create(['uploader_id' => $underMin->id]);

        $this->actingAs($admin)->post(route('admin.certificates.issue'), [
            'user_id' => $underMin->id,
        ])->assertSessionHasErrors('user_id');
        $this->assertDatabaseCount('certificates', 0);

        // Tambah 1 materi sehingga memenuhi syarat, terbitkan sekali, lalu coba terbitkan lagi.
        Material::factory()->create(['uploader_id' => $underMin->id]);
        $this->actingAs($admin)->post(route('admin.certificates.issue'), ['user_id' => $underMin->id])
            ->assertSessionHas('status');

        $this->actingAs($admin)->post(route('admin.certificates.issue'), ['user_id' => $underMin->id])
            ->assertSessionHasErrors('user_id');
        $this->assertDatabaseCount('certificates', 1);
    }
}
