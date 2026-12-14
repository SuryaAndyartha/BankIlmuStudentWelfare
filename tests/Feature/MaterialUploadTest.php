<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Material;
use App\Models\MaterialType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MaterialUploadTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $over = []): array
    {
        return array_merge([
            'course_id' => Course::factory()->create()->id,
            'material_type_id' => MaterialType::query()->value('id'),
            'title' => 'Catatan struktur data pertemuan 5',
            'academic_year' => '2025/2026',
            'source' => 'file',
        ], $over);
    }

    private function pdf(string $content = 'isi materi A', string $name = 'catatan.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, "%PDF-1.4\n{$content}\n%%EOF");
    }

    public function test_unggahan_mahasiswa_masuk_antrean_dan_berkas_disimpan_privat(): void
    {
        $student = User::factory()->create();
        $moderator = User::factory()->moderator()->create();
        $payload = $this->payload(['file' => $this->pdf()]);
        $moderator->moderatedCourses()->attach($payload['course_id']);

        $this->actingAs($student)->post(route('materials.store'), $payload)->assertRedirect(route('materials.mine'));

        $material = Material::firstOrFail();
        $this->assertSame('pending', $material->status);
        $this->assertNotNull($material->file->file_hash);
        Storage::disk('local')->assertExists($material->file->file_path);
        $this->assertDatabaseHas('notifications', ['user_id' => $moderator->id, 'type' => 'new_submission']);
    }

    public function test_unggahan_moderator_di_matkulnya_langsung_tayang(): void
    {
        $moderator = User::factory()->moderator()->create();
        $payload = $this->payload(['file' => $this->pdf()]);
        $moderator->moderatedCourses()->attach($payload['course_id']);

        $this->actingAs($moderator)->post(route('materials.store'), $payload);

        $this->assertSame('approved', Material::firstOrFail()->status);
    }

    public function test_berkas_duplikat_ditolak_dengan_tautan_ke_materi_lama(): void
    {
        $student = User::factory()->create();
        $this->actingAs($student)->post(route('materials.store'), $this->payload(['file' => $this->pdf('sama persis')]));
        $first = Material::firstOrFail();

        $this->actingAs($student)
            ->post(route('materials.store'), $this->payload(['file' => $this->pdf('sama persis', 'nama-lain.pdf'), 'title' => 'Judul berbeda sama sekali']))
            ->assertSessionHasErrors('file')
            ->assertSessionHas('duplicate_material_id', $first->id);

        $this->assertDatabaseCount('materials', 1);
    }

    public function test_berkas_terlalu_besar_ditolak(): void
    {
        config(['bankilmu.max_upload_kb' => 100]);
        $file = UploadedFile::fake()->create('besar.pdf', 150, 'application/pdf');

        $this->actingAs(User::factory()->create())
            ->post(route('materials.store'), $this->payload(['file' => $file]))
            ->assertSessionHasErrors('file');
    }

    public function test_ekstensi_berkas_tidak_dikenal_ditolak(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('materials.store'), $this->payload(['file' => UploadedFile::fake()->create('skrip.exe', 10)]))
            ->assertSessionHasErrors('file');
    }

    public function test_link_harus_dari_google_drive(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('materials.store'), $this->payload(['source' => 'link', 'external_url' => 'https://contoh.com/berkas.pdf']))
            ->assertSessionHasErrors('external_url');

        $this->actingAs($user)
            ->post(route('materials.store'), $this->payload(['source' => 'link', 'external_url' => 'https://drive.google.com/file/d/abc/view']))
            ->assertSessionHasNoErrors();

        $this->assertTrue(Material::firstOrFail()->file->isExternal());
    }

    public function test_tahun_ajaran_harus_berurutan(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('materials.store'), $this->payload(['file' => $this->pdf(), 'academic_year' => '2025/2027']))
            ->assertSessionHasErrors('academic_year');
    }
}
