<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Field>
 */
class FieldFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => 'Lapangan '.fake()->bothify('?-##'),
            'description' => fake()->sentence(),
            'price_per_hour' => fake()->randomElement([50000, 75000, 100000, 150000]),
            'location' => 'Bengkalis',
        ];
    }
}
