<?php
namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Tests\TestCase;

class UserConfig
{
    public static function createTestUser() : User
    {
        return User::factory()->create([
            'email' => 'test-' . uniqid() . '@example.com',
            'password' => bcrypt('password123'),
            'name' => 'Test User'
        ]);
    }

    public static function createTestTask(User $user) : Task
    {
        return Task::factory()->create([
            'title' => 'Test Task',
            'description' => 'This is a test task',
            'status' => 'planned',
            'user_id' => $user->id
        ]);
    }

    public static function createTokenAuth(User $user , TestCase $testCase)
    {
        return $testCase->postJson('/api/tokens/create', [
            'email' => $user->email,
            'password' => 'password123',
        ]);
    }

    public static function getToken($response) : string
    {
        $responseData = $response->json();
        return $responseData['data']['token'];
    }
}
