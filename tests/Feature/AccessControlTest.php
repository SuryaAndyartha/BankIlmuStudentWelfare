<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login(): void
    {
        $material = Material::factory()->withPdf()->create();

        foreach (['/materi', '/dashboard', "/materi/{$material->id}", "/materi/{$material->id}/unduh", "/materi/{$material->id}/pratinjau", '/moderasi', '/admin/pengguna'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_berkas_tidak_bisa_diakses_lewat_url_publik(): void
    {
        $material = Material::factory()->withPdf()->create();

        $this->assertStringNotContainsString('public', $material->file->file_path);
        $this->get('/storage/'.$material->file->file_path)->assertNotFound();
    }

    public function test_mahasiswa_ditolak_di_halaman_admin_dan_moderasi(): void
    {
        $student = User::factory()->create();

        foreach (['/admin/pengguna', '/admin/mata-kuliah', '/admin/tempat-sampah', '/moderasi', '/moderasi/laporan', '/laporan'] as $url) {
            $this->actingAs($student)->get($url)->assertForbidden();
        }
    }

    public function test_moderator_tidak_bisa_masuk_halaman_admin(): void
    {
        $moderator = User::factory()->moderator()->create();

        $this->actingAs($moderator)->get('/admin/pengguna')->assertForbidden();
        $this->actingAs($moderator)->get('/moderasi')->assertOk();
    }

    public function test_moderator_hanya_bisa_menyetujui_materi_matkul_yang_ditugaskan(): void
    {
        [$mine, $other] = Course::factory()->count(2)->create();
        $moderator = User::factory()->moderator()->create();
        $moderator->moderatedCourses()->attach($mine);

        $own = Material::factory()->pending()->for($mine)->create();
        $foreign = Material::factory()->pending()->for($other)->create();

        $this->actingAs($moderator)->post(route('moderation.approve', $foreign))->assertForbidden();
        $this->assertSame('pending', $foreign->fresh()->status);

        $this->actingAs($moderator)->post(route('moderation.approve', $own))->assertRedirect();
        $this->assertSame('approved', $own->fresh()->status);
    }

    public function test_materi_pending_hanya_terlihat_oleh_pengunggah_dan_moderatornya(): void
    {
        $material = Material::factory()->pending()->withPdf()->create();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('materials.show', $material))->assertForbidden();
        $this->actingAs($stranger)->get(route('materials.preview', $material))->assertForbidden();
        $this->actingAs($stranger)->get(route('materials.download', $material))->assertForbidden();

        $this->actingAs($material->uploader)->get(route('materials.show', $material))->assertOk();
    }

    public function test_mahasiswa_hanya_bisa_mengubah_materi_sendiri_selama_pending(): void
    {
        $owner = User::factory()->create();
        $pending = Material::factory()->pending()->for($owner, 'uploader')->create();
        $approved = Material::factory()->for($owner, 'uploader')->create();
        $othersPending = Material::factory()->pending()->create();

        $this->actingAs($owner)->get(route('materials.edit', $pending))->assertOk();
        $this->actingAs($owner)->get(route('materials.edit', $approved))->assertForbidden();
        $this->actingAs($owner)->get(route('materials.edit', $othersPending))->assertForbidden();
        $this->actingAs($owner)->delete(route('materials.destroy', $approved))->assertForbidden();
    }

    public function test_hanya_admin_yang_bisa_memulihkan_dari_tempat_sampah(): void
    {
        $material = Material::factory()->create();
        $material->delete();
        $moderator = User::factory()->moderator()->create();
        $moderator->moderatedCourses()->attach($material->course_id);

        $this->actingAs($moderator)->post(route('admin.trash.restore', $material->id))->assertForbidden();

        $this->actingAs(User::factory()->admin()->create())->post(route('admin.trash.restore', $material->id))->assertRedirect();
        $this->assertFalse($material->fresh()->trashed());
    }

    public function test_pratinjau_pdf_dilayani_inline_untuk_pengguna_yang_masuk(): void
    {
        $material = Material::factory()->withPdf()->create();

        $this->actingAs(User::factory()->create())
            ->get(route('materials.preview', $material))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_unduhan_dicatat_dan_menambah_hitungan(): void
    {
        $material = Material::factory()->withPdf()->create();
        $student = User::factory()->create();

        $this->actingAs($student)->get(route('materials.download', $material))->assertOk();

        $this->assertSame(1, $material->fresh()->download_count);
        $this->assertDatabaseHas('downloads', ['material_id' => $material->id, 'user_id' => $student->id]);
    }
}
