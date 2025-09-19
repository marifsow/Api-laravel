<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register()
    {
        $userData = [
            'name' => 'John Doe',
            'username' => 'johndoe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'phone' => '+1234567890'
        ];

        $response = $this->postJson('/api/register', $userData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'user' => [
                        'id',
                        'name',
                        'username',
                        'email',
                        'phone'
                    ]
                ]);

        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'username' => 'johndoe'
        ]);
    }

    public function test_user_can_login_with_otp()
    {
        $user = User::factory()->create([
            'email' => 'john@example.com'
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'john@example.com',
            'otp' => '1111'
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'token',
                    'user'
                ]);
    }

    public function test_user_cannot_login_with_invalid_otp()
    {
        $user = User::factory()->create([
            'email' => 'john@example.com'
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'john@example.com',
            'otp' => '9999'
        ]);

        $response->assertStatus(401);
    }

    public function test_user_can_logout()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/logout');

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Logged out successfully'
                ]);
    }
}
