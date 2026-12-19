<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Field;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_daftar_lapangan_dapat_diakses(): void
    {
        $category = Category::factory()->create();
        Field::factory()->create(['category_id' => $category->id]);

        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_factory_booking_dapat_dibuat(): void
    {
        $booking = Booking::factory()->create();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'field_id' => $booking->field_id,
        ]);
    }
}
