<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Material;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/**
 * Tiga prodi HMTC: katalog per prodi, mata kuliah bersama, impor kurikulum, dan seeder inti/demo.
 */
class ProgramScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_katalog_mahasiswa_default_ke_prodinya_ditambah_matkul_bersama(): void
    {
        $if = Material::factory()->for(Course::factory()->program('5025'))->create(['title' => 'Materi khusus Informatika']);
        $rpl = Material::factory()->for(Course::factory()->program('5053'))->create(['title' => 'Materi khusus RPL']);
        $tpb = Material::factory()->for(Course::factory()->shared())->create(['title' => 'Materi Kalkulus bersama']);

        $student = User::factory()->program('5053')->create();

        $this->actingAs($student)->get('/materi')
            ->assertOk()
            ->assertSee($rpl->title)
            ->assertSee($tpb->title)
            ->assertDontSee($if->title);

        $this->actingAs($student)->get('/materi?prodi=semua')
            ->assertSee($rpl->title)
            ->assertSee($if->title);
    }

    public function test_prodi_aktif_ditandai_di_katalog_dan_form(): void
    {
        $student = User::factory()->program('5053')->create();
        $this->actingAs($student)->get('/materi')->assertSee('aria-current="true"', false)
            ->assertSeeInOrder(['is-active', 'RPL'], false);

        $course = Course::factory()->program('5054')->create();
        $this->actingAs(User::factory()->admin()->create())->get(route('admin.courses.edit', $course))
            ->assertSee('value="5054" selected', false);
    }

    public function test_staf_default_melihat_semua_prodi(): void
    {
        $if = Material::factory()->for(Course::factory()->program('5025'))->create(['title' => 'Materi khusus Informatika']);
        $rka = Material::factory()->for(Course::factory()->program('5054'))->create(['title' => 'Materi khusus RKA']);

        $this->actingAs(User::factory()->admin()->create())->get('/materi')
            ->assertSee($if->title)
            ->assertSee($rka->title);
    }

    public function test_impor_kurikulum_membaca_kolom_prodi(): void
    {
        $csv = "kode,nama,semester,sks,prodi,pilihan\n"
            ."RP234901,Uji RPL,3,3,RPL,tidak\n"
            ."RK234901,Uji RKA,4,3,5054,ya\n"
            ."UM234901,Uji Bersama,1,2,,tidak\n"
            ."XX234901,Uji Salah,1,2,Teknik Sipil,tidak\n";

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.courses.import'), ['file' => UploadedFile::fake()->createWithContent('kurikulum.csv', $csv)])
            ->assertRedirect()
            ->assertSessionHas('import_errors', fn ($errors) => count($errors) === 1);

        $this->assertSame('5053', Course::where('code', 'RP234901')->value('program_code'));
        $this->assertSame('5054', Course::where('code', 'RK234901')->value('program_code'));
        $this->assertNull(Course::where('code', 'UM234901')->value('program_code'));
        $this->assertDatabaseMissing('courses', ['code' => 'XX234901']);
    }

    public function test_seeder_tanpa_data_demo_hanya_mengisi_data_inti(): void
    {
        config(['bankilmu.seed_demo_data' => false]);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::count(), 'Hanya akun admin.');
        $this->assertSame(0, Material::count());
        $this->assertGreaterThan(0, Course::whereNull('program_code')->count());
        $this->assertGreaterThan(0, Course::where('program_code', '5053')->count());
        $this->assertGreaterThan(0, Course::where('program_code', '5054')->count());
    }

    public function test_nrp_akun_demo_memakai_nomor_urut_di_atas_400(): void
    {
        config(['bankilmu.seed_demo_data' => true]);
        $this->seed(DatabaseSeeder::class);

        $nrps = User::whereNotNull('nrp')->pluck('nrp');
        $this->assertNotEmpty($nrps);
        foreach ($nrps as $nrp) {
            $this->assertGreaterThan(400, (int) substr($nrp, -3), "NRP demo {$nrp} bisa bentrok dengan mahasiswa asli.");
        }
        $this->assertEqualsCanonicalizing(['5025', '5053', '5054'], User::whereNotNull('program_code')->distinct()->pluck('program_code')->all());
    }
}
