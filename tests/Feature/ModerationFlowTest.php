<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\MaterialReport;
use App\Models\MaterialRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModerationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_setujui_materi_mengirim_notifikasi_ke_pengunggah(): void
    {
        $material = Material::factory()->pending()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('moderation.approve', $material))->assertRedirect();

        $this->assertSame('approved', $material->fresh()->status);
        $this->assertSame($admin->id, $material->fresh()->reviewed_by);
        $this->assertDatabaseHas('notifications', ['user_id' => $material->uploader_id, 'type' => 'material_approved']);
        $this->assertDatabaseHas('activity_logs', ['action' => 'material.approved', 'user_id' => $admin->id]);
    }

    public function test_penolakan_wajib_menyertakan_alasan(): void
    {
        $material = Material::factory()->pending()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('moderation.reject', $material), ['reject_reason' => ''])
            ->assertSessionHasErrors('reject_reason', null, 'reject'.$material->id);
        $this->assertSame('pending', $material->fresh()->status);

        $this->actingAs($admin)->post(route('moderation.reject', $material), ['reject_reason' => 'Berkas hanya berisi sampul.']);
        $this->assertSame('rejected', $material->fresh()->status);
        $this->assertDatabaseHas('notifications', ['user_id' => $material->uploader_id, 'type' => 'material_rejected']);
    }

    public function test_materi_ditolak_yang_diperbaiki_kembali_ke_antrean(): void
    {
        $material = Material::factory()->create(['status' => 'rejected', 'reject_reason' => 'Buram']);

        $this->actingAs($material->uploader)->put(route('materials.update', $material), [
            'course_id' => $material->course_id,
            'material_type_id' => $material->material_type_id,
            'title' => 'Judul yang sudah diperbaiki',
            'academic_year' => '2025/2026',
            'source' => 'link',
            'external_url' => 'https://drive.google.com/file/d/baru/view',
        ])->assertRedirect();

        $this->assertSame('pending', $material->fresh()->status);
        $this->assertNull($material->fresh()->reject_reason);
    }

    public function test_laporan_materi_bisa_menyembunyikan_materi_dan_memberi_kabar_pelapor(): void
    {
        $material = Material::factory()->create();
        $reporter = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($reporter)->post(route('material-reports.store', $material), ['reason' => 'rusak', 'details' => 'Halaman kosong'])
            ->assertRedirect();
        $report = MaterialReport::firstOrFail();

        $this->actingAs($admin)->post(route('moderation.reports.handle', $report), [
            'action' => 'hide',
            'resolution_note' => 'Disembunyikan sampai berkas diperbaiki.',
        ])->assertRedirect();

        $this->assertSame('hidden', $material->fresh()->status);
        $this->assertSame('resolved', $report->fresh()->status);
        $this->assertDatabaseHas('notifications', ['user_id' => $reporter->id, 'type' => 'report_handled']);
        $this->assertDatabaseHas('notifications', ['user_id' => $material->uploader_id, 'type' => 'material_hidden']);

        // Materi yang disembunyikan tidak tampil di katalog.
        $this->actingAs($reporter)->get(route('materials.index'))->assertDontSee($material->title);
    }

    public function test_permintaan_bisa_didukung_sekali_dan_dipenuhi(): void
    {
        $requester = User::factory()->create();
        $voter = User::factory()->create();
        $material = Material::factory()->create();
        $request = MaterialRequest::create([
            'user_id' => $requester->id,
            'course_id' => $material->course_id,
            'title' => 'Butuh soal UTS tahun lalu',
        ]);

        $this->actingAs($voter)->post(route('requests.vote', $request));
        $this->assertSame(1, $request->votes()->count());
        $this->actingAs($voter)->post(route('requests.vote', $request)); // batal
        $this->assertSame(0, $request->votes()->count());
        $this->actingAs($requester)->post(route('requests.vote', $request))->assertForbidden();

        $this->actingAs($voter)->post(route('requests.vote', $request));
        $this->actingAs($voter)->post(route('requests.fulfill', $request), ['material_id' => $material->id])->assertRedirect();

        $this->assertSame('fulfilled', $request->fresh()->status);
        $this->assertDatabaseHas('notifications', ['user_id' => $requester->id, 'type' => 'request_fulfilled']);
    }
}
