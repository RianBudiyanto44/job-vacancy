<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vacancy>
 */
class VacancyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->jobTitle(),
            'company_name' => $this->faker->company(),
            'location' => $this->faker->city(),
            'employment_type' => $this->faker->randomElement(['Full-time', 'Part-time', 'Contract']),
            'salary_range' => $this->faker->numberBetween(5, 20) . ' - ' . $this->faker->numberBetween(25, 50) . ' Juta',
            'description' => $this->faker->paragraph(),
            'user_id' => \App\Models\User::factory(),
            'position' => $this->faker->jobTitle(),
            'candidates_needed' => $this->faker->numberBetween(1, 5),
            'active_until' => $this->faker->dateTimeBetween('now', '+3 months')->format('Y-m-d'),
            'min_experience' => $this->faker->numberBetween(0, 5),
        ];
    }
}
