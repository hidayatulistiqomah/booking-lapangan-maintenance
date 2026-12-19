<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Field;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'field_id' => 'required|exists:fields,id',
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'whatsapp_number' => 'required|string|regex:/^[0-9]{10,15}$/',
            'booking_time' => 'required|date|after:now',
        ]);

        $field = Field::findOrFail($validated['field_id']);
        $price = $field->price_per_hour;

        $startTime = Carbon::parse($validated['booking_time']);
        $windowStart = $startTime->copy()->subHour();
        $windowEnd = $startTime->copy()->addHour();

        return DB::transaction(function () use ($validated, $price, $windowStart, $windowEnd) {
            // Cek apakah ada booking yang tumpang tindih dalam rentang 1 jam
            $existingBooking = Booking::where('field_id', $validated['field_id'])
                ->where('booking_time', '>', $windowStart)
                ->where('booking_time', '<', $windowEnd)
                ->whereIn('status', ['pending', 'confirmed'])
                ->lockForUpdate()
                ->exists();

            if ($existingBooking) {
                return back()->withErrors(['booking_time' => 'Waktu ini sudah dipesan.'])->withInput();
            }

            // Buat booking dengan status default 'pending'
            Booking::create(array_merge($validated, [
                'price' => $price,
                'status' => 'pending',
            ]));

            // Flash success message
            return back()->with('success', 'Booking telah dibuat, menunggu konfirmasi admin.');
        });
    }
}
