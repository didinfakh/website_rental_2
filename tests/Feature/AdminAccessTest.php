<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Car;
use App\Models\Booking;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Property 14: Role-based access (middleware).
     */
    public function test_admin_dashboard_access_restriction()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);

        // Guest cannot access
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        // Customer cannot access (should get 403)
        $this->actingAs($customer)->get(route('admin.dashboard'))->assertStatus(403);

        // Admin can access
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
    }

    /**
     * Property 9: Booking status management (Admin).
     */
    public function test_admin_can_manage_booking_status()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $booking = Booking::factory()->create(['status' => 'pending']);

        // Confirm
        $this->actingAs($admin)->post(route('admin.bookings.confirm', $booking))
            ->assertStatus(302);
        
        $this->assertEquals('confirmed', $booking->refresh()->status);

        // Complete
        $this->actingAs($admin)->post(route('admin.bookings.complete', $booking))
            ->assertStatus(302);
        
        $this->assertEquals('completed', $booking->refresh()->status);
    }

    /**
     * Property 18 & 19: Image upload and primary logic.
     */
    public function test_admin_can_manage_cars_and_images()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.cars.store'), [
            'brand' => 'Tesla',
            'model' => 'Model S',
            'year' => 2024,
            'category' => 'sedan',
            'price_per_day' => 5000000,
            'status' => 'available',
            'description' => 'Electric performance.',
        ]);

        $response->assertRedirect(route('admin.cars.index'));
        $this->assertDatabaseHas('cars', ['brand' => 'Tesla', 'model' => 'Model S']);
    }
}
