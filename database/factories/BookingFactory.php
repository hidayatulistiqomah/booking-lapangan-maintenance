<?php

namespace Database\Factories;

use App\Models\Field;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'field_id' => Field::factory(),
            'name' => fake()->name(),
            'address' => fake()->address(),
            'whatsapp_number' => '08'.fake()->numerify('##########'),
            'booking_time' => now()->addDay()->setTime(10, 0)->format('Y-m-d H:i:s'),
            'status' => 'pending',
        ];
    }
}
