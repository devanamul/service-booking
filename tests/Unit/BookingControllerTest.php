<?php

namespace Tests\Unit;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Validation\ValidationException;

class BookingControllerTest extends TestCase
{
    use RefreshDatabase;

    /** ---------------- Positive Tests ---------------- */

    public function test_it_can_list_user_bookings()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Booking::factory()->count(3)->create(['user_id' => $user->id]);

        $response = $this->getJson('/api/bookings');

        $response->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonCount(3, 'data');
    }

    public function test_it_can_create_a_booking()
    {
        $user = User::factory()->create();
        $service = Service::factory()->create();
        $this->actingAs($user);

        $response = $this->postJson('/api/bookings', [
            'service_id' => $service->id,
            'booking_date' => now()->addDay()->toDateString(),
            'status' => 'pending',
        ]);

        $response->assertStatus(201)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'service_id' => $service->id,
        ]);
    }

    public function test_it_can_list_all_bookings()
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $service = Service::factory()->create();
        $users = User::factory()->count(2)->create();

        foreach ($users as $user) {
            Booking::factory()->create([
                'user_id' => $user->id,
                'service_id' => $service->id,
            ]);
        }

        $response = $this->getJson('/api/admin/bookings');

        $response->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonCount(2, 'data');

        $data = $response->json('data');
        $this->assertArrayHasKey('user', $data[0]);
        $this->assertArrayHasKey('service', $data[0]);
    }

    /** ---------------- Negative Tests ---------------- */

    public function test_booking_creation_fails_with_invalid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->postJson('/api/bookings', [
            // missing service_id and booking_date
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['service_id', 'booking_date']);
    }
}
