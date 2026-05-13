<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentCardFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'STU-' . $this->faker->unique()->numberBetween(10000, 99999),
            'student_id' => Student::factory(),
        ];
    }
}
