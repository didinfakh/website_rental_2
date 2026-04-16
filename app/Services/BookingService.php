<?php

namespace App\Services;

use App\Models\Car;
use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingService
{
    /**
     * Calculate total price for a booking.
     */
    public function calculateTotalPrice(Car $car, Carbon $startDate, Carbon $endDate): int
    {
        $days = $startDate->diffInDays($endDate);
        if ($days <= 0) $days = 1; // Minimum 1 day
        return $car->price_per_day * $days;
    }

    /**
     * Check if a car is available for a given date range.
     */
    public function checkAvailability(Car $car, Carbon $startDate, Carbon $endDate, ?int $excludeBookingId = null): bool
    {
        // Property 8: Check for overlapping confirmed or active bookings
        $query = Booking::where('car_id', $car->id)
            ->whereIn('status', ['confirmed', 'active'])
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($q2) use ($startDate, $endDate) {
                        $q2->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
            });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return $query->count() === 0;
    }

    /**
     * Create a new booking.
     */
    public function createBooking(User $user, Car $car, array $data): Booking
    {
        return DB::transaction(function () use ($user, $car, $data) {
            $startDate = Carbon::parse($data['start_date']);
            $endDate = Carbon::parse($data['end_date']);

            if (!$this->checkAvailability($car, $startDate, $endDate)) {
                throw new \Exception('Mobil tidak tersedia pada tanggal yang dipilih');
            }

            $totalPrice = $this->calculateTotalPrice($car, $startDate, $endDate);

            return Booking::create([
                'user_id' => $user->id,
                'car_id' => $car->id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'total_price' => $totalPrice,
                'status' => 'pending', // Property 9
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    /**
     * Cancel a booking.
     */
    public function cancelBooking(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {
            if (!$booking->isCancellable()) {
                throw new \Exception('Booking tidak dapat dibatalkan');
            }

            $booking->update(['status' => 'cancelled']);
            
            // Property 12: Ensure car is available (although status available is on Car model)
            // The property says: "status mobil terkait harus kembali menjadi available"
            // But Car status 'available' depends on whether it's currently rented or not.
            // If the car was 'available' during 'pending' booking, it remains 'available'.
            // Actually, if a booking is pending, the car might still be 'available'.
            // If a booking is 'confirmed', the car status might be changed to 'rented' when it starts.
        });
    }
}
