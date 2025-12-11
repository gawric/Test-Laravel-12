<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TokenAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'mysql');
        config()->set('database.connections.mysql.database', 'laravel_db_test');
    }


    /** @test */
    public function it_can_obtain_api_token_and_access_protected_route()
    {

        $this->user = User::factory()->create([
            'email' => 'test-' . uniqid() . '@example.com',
            'password' => bcrypt('password123'),
            'name' => 'Test User'
        ]);


        $response = $this->postJson('/api/tokens/create', [
            'email' => $this->user->email,
            'password' => 'password123',
        ]);

        $response->assertStatus(201);

        $responseData = $response->json();
        $token  = $responseData['data']['token'];


        $userResponse = $this->getJson('/api/user', [
            'Authorization' => 'Bearer ' . $token,
        ]);


        $userResponse->assertStatus(200);
        $userResponse->assertJson([
            'id' => $this->user->id,
            'name' => $this->user->name,
            'email' => $this->user->email,
        ]);
    }

    /** @test */
    public function it_denies_access_with_invalid_token()
    {
        $this->user = User::factory()->create([
            'email' => 'test-' . uniqid() . '@example.com',
            'password' => bcrypt('password123'),
            'name' => 'Test User'
        ]);


        $validResponse = $this->postJson('/api/tokens/create', [
            'email' => $this->user->email,
            'password' => 'password123',
        ]);

        $validResponse->assertStatus(201);
        $validToken = $validResponse->json()['data']['token'];


        $invalidTokens = [
            'invalid-token-string',
            'Bearer ' . $validToken . 'modified',
            'Bearer ' . strrev($validToken),
            '',
            'Bearer ',
            'Bearer ' . base64_encode('fake-data')
        ];

        foreach ($invalidTokens as $token) {
            $response = $this->getJson('/api/user', [
                'Authorization' => $token,
            ]);

            $response->assertStatus(401);
            $response->assertJsonStructure([
                'error' => [
                    'message',
                    'code'
                ]
            ]);
        }


        $responseWithoutToken = $this->getJson('/api/user');
        $responseWithoutToken->assertStatus(401);
        $responseWithoutToken->assertJsonStructure([
            'error' => [
                'message',
                'code'
            ]
        ]);
    }

}
