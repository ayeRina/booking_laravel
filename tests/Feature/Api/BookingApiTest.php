<?php

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('booking API', function () {
    it('registers a user and returns an access token', function () {
        $response = $this->postJson('/api/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'user' => ['id', 'name', 'email'],
                'token',
            ]);
    });

    it('logs in a user and allows creating a booking', function () {
        $user = User::factory()->create([
            'email' => 'john@example.com',
            'password' => bcrypt('password123'),
        ]);

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['token']);

        $token = $loginResponse->json('token');

        $bookingResponse = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/bookings', [
                'service' => 'Massage',
                'booking_date' => '2026-07-20',
            ]);

        $bookingResponse->assertStatus(201)
            ->assertJsonPath('service', 'Massage');

        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'service' => 'Massage',
        ]);
    });

    it('prevents users from viewing another users booking', function () {
        $owner = User::factory()->create();
        $viewer = User::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($viewer)
            ->getJson('/api/bookings/'.$booking->id)
            ->assertStatus(403);
    });
});
