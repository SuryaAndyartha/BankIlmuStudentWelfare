<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class CourseImportTest extends TestCase
{
    use RefreshDatabase;

    private function makeXlsx(array $rows, string $filename = 'matkul.xlsx'): UploadedFile
    {
        $spreadsheet = new Spreadsheet;
        $spreadsheet->getActiveSheet()->fromArray($rows);

        $tmp = tempnam(sys_get_temp_dir(), 'bi_xlsx_');
        $path = $tmp.'.xlsx';
        @unlink($tmp);
        (new Xlsx($spreadsheet))->save($path);

        return new UploadedFile(
            $path,
            $filename,
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );
    }

    public function test_admin_bisa_unduh_templat_xlsx(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.courses.template'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->assertStringStartsWith('PK', $response->streamedContent());
    }

    public function test_impor_xlsx_sungguhan_membuat_memperbarui_dan_mencatat_baris_gagal(): void
    {
        $admin = User::factory()->admin()->create();
        $existing = Course::factory()->create([
            'code' => 'IF234801',
            'name' => 'Nama Lama',
            'semester' => 3,
            'sks' => 3,
            'program_code' => '5025',
            'is_elective' => false,
        ]);

        $file = $this->makeXlsx([
            ['kode', 'nama', 'semester', 'sks', 'prodi', 'pilihan'],
            ['IF234801', 'Nama Baru Diperbarui', 4, 4, '5025', 'tidak'],
            ['RP234802', 'Arsitektur Perangkat Lunak', 5, 3, 'RPL', 'ya'],
            ['UM234803', 'Pancasila Bersama', 1, 2, 'bersama', 'tidak'],
            ['', '', '', '', '', ''], // baris kosong dilewati
            ['RK234804', 'Prodi Tidak Dikenal', 6, 3, '9999', 'tidak'],
            ['IF234805', 'Semester Salah', 9, 3, '5025', 'tidak'],
        ]);

        try {
            $response = $this->actingAs($admin)->post(route('admin.courses.import'), [
                'file' => $file,
            ]);

            $response->assertRedirect(route('admin.courses.index'));
            $response->assertSessionHas('status', 'Impor selesai: 2 mata kuliah baru, 1 diperbarui.');

            $importErrors = session('import_errors');
            $this->assertCount(2, $importErrors);
            $this->assertStringContainsString('9999', $importErrors[0]);
            $this->assertStringContainsString('luar rentang', $importErrors[1]);

            $existing->refresh();
            $this->assertSame('Nama Baru Diperbarui', $existing->name);
            $this->assertSame(4, $existing->semester);
            $this->assertSame(4, $existing->sks);

            $this->assertDatabaseHas('courses', [
                'code' => 'RP234802',
                'program_code' => '5053',
                'is_elective' => true,
            ]);
            $this->assertDatabaseHas('courses', [
                'code' => 'UM234803',
                'program_code' => null,
                'is_elective' => false,
            ]);
            $this->assertDatabaseMissing('courses', ['code' => 'RK234804']);
            $this->assertDatabaseMissing('courses', ['code' => 'IF234805']);
        } finally {
            @unlink($file->getRealPath());
        }
    }

    public function test_impor_menolak_xlsx_tanpa_kolom_wajib(): void
    {
        $admin = User::factory()->admin()->create();
        $file = $this->makeXlsx([
            ['kode', 'nama', 'semester'],
            ['IF234810', 'Tanpa SKS', 2],
        ]);

        try {
            $this->actingAs($admin)->post(route('admin.courses.import'), ['file' => $file])
                ->assertSessionHasErrors('file', null, 'import');
        } finally {
            @unlink($file->getRealPath());
        }
    }

    public function test_mahasiswa_tidak_bisa_impor_mata_kuliah(): void
    {
        $student = User::factory()->create();
        $file = $this->makeXlsx([
            ['kode', 'nama', 'semester', 'sks'],
            ['IF234899', 'Ilegal', 1, 3],
        ]);

        try {
            $this->actingAs($student)->post(route('admin.courses.import'), ['file' => $file])
                ->assertForbidden();
        } finally {
            @unlink($file->getRealPath());
        }
    }
}
