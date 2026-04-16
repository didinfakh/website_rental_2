<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Models\Car;
use App\Models\User;
use App\Models\Booking;
use App\Services\BookingService;
use Carbon\Carbon;
use Eris\TestTrait;
use Eris\Generators;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BookingServiceTest extends TestCase
{
    use RefreshDatabase, TestTrait;

    protected $bookingService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->bookingService = new BookingService();
    }

    /**
     * Property 8: Total price = price_per_day * rental_days (days between start and end)
     */
    public function test_price_calculation_property()
    {
        $car = Car::factory()->create(['price_per_day' => 1000]);

        $this->forAll(
            Generators::choose(1, 30) // rental days
        )
        ->then(function ($days) use ($car) {
            $startDate = Carbon::now()->addDays(1);
            $endDate = $startDate->copy()->addDays($days);
            
            $price = $this->bookingService->calculateTotalPrice($car, $startDate, $endDate);
            
            $this->assertEquals($car->price_per_day * $days, $price);
        });
    }

    /**
     * Property 16: No overlapping bookings for the same car
     */
    public function test_booking_overlap_prevention()
    {
        $user = User::factory()->create();
        $car = Car::factory()->create();

        // Create initial booking: Day 5 to Day 10
        // Important: status must be confirmed or active for checkAvailability to see it
        $start1 = Carbon::now()->addDays(5)->startOfDay();
        $end1 = Carbon::now()->addDays(10)->startOfDay();
        
        Booking::factory()->create([
            'user_id' => $user->id,
            'car_id' => $car->id,
            'start_date' => $start1,
            'end_date' => $end1,
            'status' => 'confirmed',
        ]);

        // Scenario 1: Completely inside (Day 6-9) - Should fail
        $this->assertFalse($this->bookingService->checkAvailability($car, $start1->copy()->addDay(), $end1->copy()->subDay()));

        // Scenario 2: Overlap start (Day 4-6) - Should fail
        $this->assertFalse($this->bookingService->checkAvailability($car, $start1->copy()->subDay(), $start1->copy()->addDay()));

        // Scenario 3: Overlap end (Day 9-11) - Should fail
        $this->assertFalse($this->bookingService->checkAvailability($car, $end1->copy()->subDay(), $end1->copy()->addDay()));

        // Scenario 4: Completely outside BEFORE (Day 1-4) - Should pass
        $this->assertTrue($this->bookingService->checkAvailability($car, $start1->copy()->subDays(4), $start1->copy()->subDay()));

        // Scenario 5: Completely outside AFTER (Day 11-14) - Should pass
        $this->assertTrue($this->bookingService->checkAvailability($car, $end1->copy()->addDay(), $end1->copy()->addDays(4)));
    }
}
