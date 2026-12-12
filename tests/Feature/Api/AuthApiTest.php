<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_user_can_login_and_receive_api_token(): void
    {
        $this->withoutExceptionHandling();
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@tst.net',
            'password' => Hash::make('password'),
        ]);
        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);
        $response->assertOk();
        $this->assertSame(1, $user->tokens()->count());
        $response->assertJsonStructure([
            'token',
            'user' => [
                'id',
                'name',
                'email',
            ],
        ]);
        $response->assertJsonPath('user.id', $user->id);
        $response->assertJsonPath('user.name', $user->name);
        $response->assertJsonPath('user.email', $user->email);
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@tst.net',
            'password' => Hash::make('password'),
        ]);
        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);
        $response->assertUnauthorized();
        $this->assertSame(0, $user->tokens()->count());
        $response->assertJsonPath('message', 'Invalid credentials');
        $response->assertJsonMissingPath('token');
    }

    public function test_user_can_register_via_api(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@tst.net',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);
        $response->assertCreated();
        $this->assertSame(1, User::count());
        $response->assertJsonStructure([
            'token',
            'user' => [
                'id',
                'name',
                'email',
            ],
        ]);
        $user = User::where('email', 'test@tst.net')->firstOrFail();
        $this->assertSame(1, $user->tokens()->count());
        $response->assertJsonPath('user.id', $user->id);
        $response->assertJsonPath('user.name', 'Test User');
        $response->assertJsonPath('user.email', 'test@tst.net');
        $this->assertTrue(
            Hash::check('password', $user->password)
        );
        $this->assertSame('user', $user->role);
        $response->assertJsonMissingPath('user.password');
    }

    public function test_user_cannot_register_with_existing_email(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@tst.net',
            'password' => Hash::make('password'),
        ]);
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@tst.net',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);
        $response->assertUnprocessable();
        $this->assertSame(1, User::count());
        $response->assertJsonValidationErrors(['email']);
        $response->assertJsonMissingPath('token');
    }
    public function test_unauthenticated_user_cannot_access_protected_api(): void
    {
        $response = $this->getJson('/api/user');
        $response->assertUnauthorized();
        $response->assertJsonPath('message', 'Unauthenticated.');
    }

    public function test_user_can_access_protected_api_with_valid_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;
        $response = $this->withToken($token)->getJson('/api/user');
        $response->assertOk();
        $response->assertJsonPath('id', $user->id);
        $response->assertJsonPath('name', $user->name);
        $response->assertJsonPath('email', $user->email);
        $response->assertJsonMissingPath('password');
    }

    public function test_user_can_logout_and_revoke_current_token(): void
    {
        $user = User::factory()->create();
        $token1 = $user->createToken('device-one');
        $token2 = $user->createToken('device-two');
        $response = $this->withToken($token1->plainTextToken)
            ->postJson('/api/logout');
        $response->assertOk();
        $response->assertJsonPath('message', 'Logged out successfully');
        $this->assertDatabaseMissing('personal_access_tokens',[
            'id' => $token1->accessToken->id
        ]);
        $this->assertDatabaseHas('personal_access_tokens', [
            'id' => $token2->accessToken->id
        ]);
    }

    
    

}
