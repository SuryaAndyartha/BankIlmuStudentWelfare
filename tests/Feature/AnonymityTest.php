<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnonymityTest extends TestCase
{
    use RefreshDatabase;

    private function anonymousMaterial(): Material
    {
        $uploader = User::factory()->create(['name' => 'Rahasia Pengunggah']);

        return Material::factory()->withPdf()->create(['uploader_id' => $uploader->id, 'is_anonymous' => true]);
    }

    public function test_mahasiswa_lain_melihat_anonim(): void
    {
        $material = $this->anonymousMaterial();
        $other = User::factory()->create();

        $this->actingAs($other)->get(route('materials.show', $material))
            ->assertOk()->assertSee('Anonim')->assertDontSee('Rahasia Pengunggah');
        $this->actingAs($other)->get(route('materials.index', ['prodi' => 'semua']))
            ->assertOk()->assertDontSee('Rahasia Pengunggah');
    }

    public function test_pemilik_admin_dan_moderator_matkul_melihat_nama_asli(): void
    {
        $material = $this->anonymousMaterial();
        $moderator = User::factory()->moderator()->create();
        $moderator->moderatedCourses()->attach($material->course_id);
        $otherModerator = User::factory()->moderator()->create();

        foreach ([$material->uploader, User::factory()->admin()->create(), $moderator] as $viewer) {
            $this->actingAs($viewer)->get(route('materials.show', $material))
                ->assertOk()->assertSee('Rahasia Pengunggah')->assertSee('anonim');
        }

        $this->actingAs($otherModerator)->get(route('materials.show', $material))
            ->assertOk()->assertDontSee('Rahasia Pengunggah');
    }

    public function test_ulasan_dan_permintaan_bisa_anonim(): void
    {
        $material = Material::factory()->withPdf()->create();
        $reviewer = User::factory()->create(['name' => 'Pengulas Pemalu']);

        $this->actingAs($reviewer)->post(route('reviews.store', $material), ['rating' => 5, 'is_anonymous' => '1'])->assertRedirect();
        $this->assertDatabaseHas('reviews', ['user_id' => $reviewer->id, 'is_anonymous' => true]);

        $this->actingAs($reviewer)->post(route('requests.store'), [
            'course_id' => $material->course_id, 'title' => 'Soal UAS tahun lalu', 'is_anonymous' => '1',
        ])->assertRedirect();
        $this->assertDatabaseHas('material_requests', ['user_id' => $reviewer->id, 'is_anonymous' => true]);

        $this->actingAs(User::factory()->create())->get(route('materials.show', $material))
            ->assertOk()->assertDontSee('Pengulas Pemalu');
    }

    public function test_pengaturan_privasi_dan_papan_kontributor(): void
    {
        $user = User::factory()->create(['name' => 'Kontributor Sembunyi']);
        Material::factory()->create(['uploader_id' => $user->id]);

        $this->actingAs(User::factory()->create())->get(route('leaderboard'))->assertSee('Kontributor Sembunyi');

        $this->actingAs($user)->put(route('profile.privacy'), ['anonymous_by_default' => '1', 'hide_from_leaderboard' => '1'])
            ->assertRedirect();
        $this->assertTrue($user->fresh()->anonymous_by_default);

        $this->actingAs(User::factory()->create())->get(route('leaderboard'))->assertDontSee('Kontributor Sembunyi');
    }
}
