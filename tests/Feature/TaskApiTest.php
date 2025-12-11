<?php

namespace Tests\Feature;

use App\Enums\ApiErrorCodes;
use App\Enums\Messages;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;


class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'mysql');
        config()->set('database.connections.mysql.database', 'laravel_db_test');
        Storage::fake('media');
    }


    /** @test */
    public function it_can_auth_user_and_create_task()
    {

        $user= UserConfig::createTestUser();

        $response = UserConfig::createTokenAuth($user , $this);
        $response->assertStatus(201);


        $token = UserConfig::getToken($response);


        $taskData = [
            'title' => 'Test Task',
            'description' => 'This is a test task description',
            'status' => 'planned',
            'user_id' => $user->id,
        ];


        $taskResponse = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/tasks', $taskData);


        $taskResponse->assertStatus(201);
        $taskResponse->assertJsonFragment($taskData);


        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'user_id' => $user->id,
            'status' => 'planned',
        ]);
    }

    /** @test */
    public function it_can_retrieve_a_single_task()
    {
        $user = UserConfig::createTestUser();
        $task = UserConfig::createTestTask($user);

        $tokenResponse = UserConfig::createTokenAuth($user , $this);

        $token = UserConfig::getToken($tokenResponse);


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson("/api/tasks/{$task->id}");


        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $task->id,
                    'title' => 'Test Task',
                    'description' => 'This is a test task',
                    'status' => 'planned',
                    'user_id' => $user->id,
                    'created_at' => $task->created_at->toISOString(),
                    'updated_at' => $task->updated_at->toISOString(),
                ]
            ]);
    }

    /** @test */
    public function it_can_update_a_task()
    {
        $user = UserConfig::createTestUser();
        $task = UserConfig::createTestTask($user);
        $tokenResponse = UserConfig::createTokenAuth($user , $this);
        $token = UserConfig::getToken($tokenResponse);


        $updatedData = [
            'title' => 'Updated Task Title',
            'description' => 'Updated task description',
            'status' => 'in_progress',
            'user_id' => $user->id,
        ];


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson("/api/tasks/{$task->id}", $updatedData);


        $response->assertStatus(200)
            ->assertJsonFragment($updatedData);


        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Task Title',
            'description' => 'Updated task description',
            'status' => 'in_progress',
        ]);


        $this->assertDatabaseCount('tasks', 1);
    }

    /** @test */
    public function it_returns_404_when_updating_nonexistent_task()
    {
        $user = UserConfig::createTestUser();

        $tokenResponse = UserConfig::createTokenAuth($user , $this);
        $token = UserConfig::getToken($tokenResponse);


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson('/api/tasks/999', [
            'title' => 'Updated Task Title',
            'description' => 'Updated task description',
            'status' => 'in_progress',
            'user_id' => $user->id,
        ]);


        $response->assertStatus(404)
            ->assertJsonFragment([
                'error' => [
                    'message' => Messages::TASK_NOT_FOUND->value,
                    'code' => ApiErrorCodes::TASK_NOT_FOUND->value
                ]
            ]);
    }

    /** @test */
    public function it_can_delete_a_task()
    {

        $user = UserConfig::createTestUser();
        $task = UserConfig::createTestTask($user);


        $tokenResponse = UserConfig::createTokenAuth($user , $this);
        $token = UserConfig::getToken($tokenResponse);


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->deleteJson("/api/tasks/{$task->id}");


        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => Messages::TASK_DELETE_SUCCESS_FULLY->value,
                'data' => null
            ]);

        // Verify the task was deleted from the database
        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }

    /** @test */
    public function it_returns_404_when_deleting_nonexistent_task()
    {

        $user = UserConfig::createTestUser();


        $tokenResponse = UserConfig::createTokenAuth($user , $this);
        $token = UserConfig::getToken($tokenResponse);


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->deleteJson('/api/tasks/999');


        $response->assertStatus(404)
            ->assertJsonFragment([
                'error' => [
                    'message' => Messages::TASK_NOT_FOUND->value,
                    'code' => ApiErrorCodes::TASK_NOT_FOUND->value
                ]
            ]);
    }

    /** @test */
    public function it_validates_task_id_on_delete()
    {

        $user = UserConfig::createTestUser();
        $tokenResponse = UserConfig::createTokenAuth($user , $this);
        $token = UserConfig::getToken($tokenResponse);


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->deleteJson('/api/tasks/0');


        $response->assertStatus(422)
        ->assertJsonFragment([
            'error' => [
                'message' => Messages::INVALID_TASK_ID->value,
                'code' => ApiErrorCodes::TASK_VALIDATION_ERROR->value
            ]
        ]);
    }





}
