<?php

namespace Database\Factories;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->jobTitle() . ' Mastery',
            'teacher_id' => Teacher::factory(),
        ];
    }
}
