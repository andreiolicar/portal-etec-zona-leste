<?php

namespace Database\Factories;

use App\Enums\GradeConcept;
use App\Models\Grade;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Grade>
 */
class GradeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_profile_id' => StudentProfile::factory(),
            'professor_id' => User::factory()->professor(),
            'bimester' => fake()->numberBetween(1, 4),
            'concept' => fake()->randomElement(GradeConcept::cases()),
            'observation' => fake()->optional()->sentence(),
        ];
    }
}
