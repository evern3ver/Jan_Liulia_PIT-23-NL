<?php

namespace Database\Factories;

use App\Models\Conference;
use Illuminate\Database\Eloquent\Factories\Factory;

class ConferenceFactory extends Factory
{
    protected $model = Conference::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(3),
            'lecturers' => fake()->name() . ', ' . fake()->name(),
            'date' => fake()->dateTimeBetween('+1 week', '+6 months')->format('Y-m-d'),
            'time' => fake()->time('H:i'),
            'address' => fake()->streetAddress() . ', ' . fake()->city(),
            'max_participants' => fake()->numberBetween(20, 200),
        ];
    }
}
