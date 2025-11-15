<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => \App\Models\Student::factory(),
            'date' => fake()->dateTimeBetween('-1 month', 'now'),
            'status' => fake()->randomElement(['present', 'absent', 'late']),
            'note' => fake()->optional()->sentence(),
            'recorded_by' => \App\Models\User::factory(),
        ];
    }
}
