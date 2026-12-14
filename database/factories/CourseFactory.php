<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    protected static int $sequence = 0;

    public function definition(): array
    {
        $n = ++static::$sequence;

        return [
            'code' => sprintf('UJI%04d', $n),
            'program_code' => '5025',
            'name' => 'Mata Kuliah Uji '.$n,
            'semester' => ($n % 8) + 1,
            'sks' => 3,
            'is_elective' => false,
        ];
    }

    public function program(?string $code): static
    {
        return $this->state(fn () => ['program_code' => $code]);
    }

    /** Mata kuliah bersama (TPB). */
    public function shared(): static
    {
        return $this->program(null);
    }
}
