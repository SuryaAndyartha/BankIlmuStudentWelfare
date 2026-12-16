<?php

namespace Tests\Feature;

use App\Http\Controllers\ReportController;
use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\Download;
use App\Models\Material;
use App\Models\MaterialReport;
use App\Models\MaterialRequest;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Tests\TestCase;

class ReportPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_lima_laporan_pdf_menghasilkan_berkas_pdf_valid_untuk_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->create(['name' => 'Kontributor Utama']);
        $course = Course::factory()->create(['code' => 'IF234501', 'name' => 'Pemrograman Web']);
        $material = Material::factory()->create([
            'course_id' => $course->id,
            'uploader_id' => $student->id,
            'title' => 'Ringkasan Laravel 13',
            'reviewed_at' => now(),
            'download_count' => 12,
        ]);
        Download::create(['material_id' => $material->id, 'user_id' => $admin->id, 'created_at' => now()]);
        MaterialRequest::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'title' => 'Butuh Latihan UAS',
        ]);
        MaterialReport::create([
            'material_id' => $material->id,
            'reporter_id' => $student->id,
            'reason' => 'rusak',
            'details' => 'Halaman terakhir terpotong',
            'status' => 'resolved',
            'handled_by' => $admin->id,
            'handled_at' => now(),
            'resolution_note' => 'Sudah diganti.',
        ]);
        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'material.approved',
            'description' => 'Menyetujui Ringkasan Laravel 13',
            'subject_type' => $material->getMorphClass(),
            'subject_id' => $material->id,
            'created_at' => now(),
        ]);

        foreach (ReportController::TYPES as $type) {
            $response = $this->actingAs($admin)->get(route('reports.show', $type));

            $response->assertOk();
            $response->assertHeader('content-type', 'application/pdf');
            $this->assertStringStartsWith('%PDF-', $response->getContent(), "Laporan {$type} harus menghasilkan PDF valid.");
        }
    }

    public function test_isi_laporan_pdf_moderator_dibatasi_pada_matkulnya_saja(): void
    {
        $moderator = User::factory()->moderator()->create();
        $assigned = Course::factory()->create(['code' => 'IF234510', 'name' => 'Matkul Tugas Moderator']);
        $other = Course::factory()->create(['code' => 'IF234511', 'name' => 'Matkul Orang Lain']);
        $moderator->moderatedCourses()->attach($assigned->id);

        $capturedHtml = '';
        Pdf::shouldReceive('loadView')
            ->once()
            ->withArgs(function (string $view, array $data) use (&$capturedHtml) {
                $capturedHtml = view($view, $data)->render();

                return $view === 'pdf.reports.materi';
            })
            ->andReturnSelf();
        Pdf::shouldReceive('setPaper')->once()->andReturnSelf();
        Pdf::shouldReceive('stream')->once()->andReturn(new Response('%PDF-mock', 200, ['Content-Type' => 'application/pdf']));

        $this->actingAs($moderator)->get(route('reports.show', 'materi'))->assertOk();

        $this->assertStringContainsString('Matkul Tugas Moderator', $capturedHtml);
        $this->assertStringNotContainsString('Matkul Orang Lain', $capturedHtml);
    }

    public function test_mahasiswa_tidak_bisa_membuka_laporan_pdf(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)->get(route('reports.show', 'materi'))->assertForbidden();
    }
}
