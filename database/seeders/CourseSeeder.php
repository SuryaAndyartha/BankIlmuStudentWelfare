<?php

namespace Database\Seeders;

use App\Models\Course;
use Database\Seeders\Data\Curriculum;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Curriculum::courses() as [$code, $name, $semester, $sks, $elective, $topics, $program]) {
            Course::updateOrCreate(['code' => $code], [
                'program_code' => $program,
                'name' => $name,
                'semester' => $semester,
                'sks' => $sks,
                'is_elective' => $elective,
                'description' => 'Pokok bahasan: '.implode(', ', $topics).'.',
            ]);
        }
    }
}
