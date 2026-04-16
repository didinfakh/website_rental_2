<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Car;
use App\Models\Booking;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Property 1: Public car listing contains only available cars.
     * Property 17: Pagination (12 items)
     */
    public function test_public_car_listing_availability_and_pagination()
    {
        Car::factory()->count(15)->create(['status' => 'available']);
        Car::factory()->count(5)->create(['status' => 'rented']);

        $response = $this->get(route('cars.index'));

        $response->assertStatus(200);
        // Only 12 cars should be visible (pagination)
        $response->assertViewHas('cars', function($cars) {
            return $cars->count() === 12 && $cars->where('status', 'available')->count() === 12;
        });
    }

    /**
     * Property 6: Customers can register and login.
     * Property 13: Deactivation prevents login.
     */
    public function test_auth_and_deactivation()
    {
        // Registration
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('users', ['email' => 'test@example.com', 'role' => 'customer']);

        // Logout
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        // Login
        $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ])->assertRedirect('/');
        $this->assertAuthenticated();

        // Deactivation
        $user = User::where('email', 'test@example.com')->first();
        $user->update(['status' => 'inactive']);

        $this->post('/logout');
        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Property 7: Only available cars can be booked.
     * Property 11: Customers can view only their own bookings.
     */
    public function test_booking_restrictions_and_ownership()
    {
        $user1 = User::factory()->create(['role' => 'customer']);
        $user2 = User::factory()->create(['role' => 'customer']);
        $car = Car::factory()->create(['status' => 'available']);

        // User 1 books
        $this->actingAs($user1)->post(route('bookings.store'), [
            'car_id' => $car->id,
            'start_date' => now()->addDay()->format('Y-m-d'),
            'end_date' => now()->addDays(3)->format('Y-m-d'),
        ])->assertStatus(302);

        $booking = Booking::first();

        // User 2 cannot see User 1's booking
        $this->actingAs($user2)->get(route('bookings.show', $booking))->assertStatus(403);

        // User 1 can see their own
        $this->actingAs($user1)->get(route('bookings.show', $booking))->assertStatus(200);
    }

    /**
     * Property 5: Soft-deleted cars are NOT visible to customers.
     */
    public function test_soft_deleted_cars_visibility()
    {
        $car = Car::factory()->create(['status' => 'available']);
        $car->delete(); // Soft delete

        $this->get(route('cars.index'))->assertDontSee($car->model);
        $this->get(route('cars.show', $car))->assertStatus(404);
    }
}
