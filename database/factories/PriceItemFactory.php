<?php

namespace Database\Factories;

use App\Models\PriceItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PriceItem>
 */
class PriceItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'group' => 'grains',
            'usd_per_ton' => fake()->randomFloat(2, 150, 600),
            'is_active' => true,
            'sort' => 0,
        ];
    }
}
