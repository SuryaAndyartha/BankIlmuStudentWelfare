<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Material;
use App\Models\MaterialType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Material>
 */
class MaterialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'material_type_id' => fn () => MaterialType::query()->value('id')
                ?? MaterialType::create(['name' => 'Catatan Kuliah', 'slug' => 'catatan-kuliah'])->id,
            'uploader_id' => User::factory(),
            'title' => 'Materi uji '.Str::random(6),
            'description' => 'Deskripsi materi uji.',
            'academic_year' => '2025/2026',
            'status' => Material::STATUS_APPROVED,
            'reviewed_at' => now(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => Material::STATUS_PENDING, 'reviewed_at' => null]);
    }

    /**
     * Tambahkan berkas PDF palsu di disk privat.
     */
    public function withPdf(): static
    {
        return $this->afterCreating(function (Material $material) {
            $contents = "%PDF-1.4\n% uji {$material->id} ".Str::random(12)."\n%%EOF";
            $path = 'materials/'.Str::uuid().'.pdf';
            \Illuminate\Support\Facades\Storage::disk('local')->put($path, $contents);
            $material->files()->create([
                'original_name' => 'uji.pdf',
                'file_path' => $path,
                'mime' => 'application/pdf',
                'size' => strlen($contents),
                'file_hash' => hash('sha256', $contents),
            ]);
        });
    }
}
