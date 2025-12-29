<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function makeActiveUser(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'name'        => 'Test User',  // ganti ke 'nama' kalau kolommu itu
            'email'       => 'user@example.com',
            'password'    => Hash::make('password123'),
            'role'        => 'staff',      // pastikan ada 'staff' di enum/kolom
            'status_akun' => 'aktif',      // pastikan kolom ini ada di tabel
        ], $attributes));
    }

    public function test_can_login_with_valid_credentials_and_returns_token(): void
    {
        $user = $this->makeActiveUser();

        $response = $this->postJson('/api/v1/login', [
            'email'       => 'user@example.com',
            'password'    => 'password123',
            'device_name' => 'test-device',
        ]);

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'token',
                'user' => ['id', 'name', 'email', 'role', 'status_akun'],
            ]);

        $this->assertEquals(1, $user->tokens()->count());
    }

    public function test_rejects_login_with_invalid_credentials(): void
    {
        $this->makeActiveUser();

        $response = $this->postJson('/api/v1/login', [
            'email'       => 'user@example.com',
            'password'    => 'wrong-password',
            'device_name' => 'test-device',
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_rejects_login_if_account_is_non_active(): void
    {
        $this->makeActiveUser(['status_akun' => 'nonaktif']);

        $response = $this->postJson('/api/v1/login', [
            'email'       => 'user@example.com',
            'password'    => 'password123',
            'device_name' => 'test-device',
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_can_return_authenticated_user_via_me(): void
    {
        $user = $this->makeActiveUser();

        $token = $user->createToken('test-device')->plainTextToken;

        $response = $this
            ->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/me');

        $response
            ->assertStatus(200)
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.email', $user->email);
    }

    public function test_can_logout_from_current_device(): void
    {
        $user = $this->makeActiveUser();

        $token = $user->createToken('test-device')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/logout')
            ->assertStatus(200)
            ->assertJson([
                'message' => 'Logout berhasil',
            ]);

        $this->assertEquals(0, $user->tokens()->count());
    }

    public function test_can_logout_from_all_devices(): void
    {
        $user = $this->makeActiveUser();

        $user->createToken('device-1');
        $user->createToken('device-2');
        $user->createToken('device-3');

        $this->assertEquals(3, $user->tokens()->count());

        $token = $user->createToken('device-main')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/logout-all')
            ->assertStatus(200)
            ->assertJson([
                'message' => 'Logout dari semua perangkat berhasil',
            ]);

        $this->assertEquals(0, $user->tokens()->count());
    }
}