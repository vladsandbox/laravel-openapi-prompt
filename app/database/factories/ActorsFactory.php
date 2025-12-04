<?php

namespace Database\Factories;

use App\Models\Actors;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActorsFactory extends Factory
{
    protected $model = Actors::class;

    public function definition(): array
    {
        $description = fake()->paragraph();

        return [
            'email' => fake()->unique()->safeEmail(),
            'description' => $description,
            'description_hash' => hash('sha256', $description),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'address' => fake()->address(),
            'height' => fake()->numberBetween(150, 200) . 'cm',
            'weight' => fake()->numberBetween(50, 120) . 'kg',
            'gender' => fake()->randomElement(['male', 'female', 'other']),
            'age' => fake()->numberBetween(18, 80),
        ];
    }
}
