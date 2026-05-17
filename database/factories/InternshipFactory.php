<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Internship;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Internship>
 */
class InternshipFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle(),
            'company_name' => fake()->company(),
            'location' => fake()->city() . ', ' . fake()->country(),
            'description' => fake()->paragraphs(3, true),
            'salary' => fake()->numberBetween(2000, 15000),
            'user_id' => User::factory(),
        ];
    }
}
