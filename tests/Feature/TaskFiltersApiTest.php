<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Http\Requests\Api\TaskFilterRequest;

class TaskFiltersApiTest extends TestCase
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
    public function it_can_retrieve_tasks_list()
    {
        $user = UserConfig::createTestUser();


        Task::factory()->count(3)->create(['user_id' => $user->id]);

        $tokenResponse = UserConfig::createTokenAuth($user, $this);
        $token = UserConfig::getToken($tokenResponse);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'description',
                        'status',
                        'completed_at',
                        'user_id',
                        'attachment',
                        'created_at',
                        'updated_at',
                    ]
                ]
            ])
            ->assertJsonCount(3, 'data');
    }

    /** @test */
    public function it_can_filter_tasks_by_status()
    {
        $user = UserConfig::createTestUser();


        Task::factory()->count(2)->create([
            'status' => 'planned',
            'user_id' => $user->id
        ]);
        Task::factory()->count(3)->create([
            'status' => 'in_progress',
            'user_id' => $user->id
        ]);

        $tokenResponse = UserConfig::createTokenAuth($user , $this);
        $token = UserConfig::getToken($tokenResponse);


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/tasks?status=planned');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/tasks?status=in_progress');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    /** @test */
    public function it_can_filter_tasks_by_user_id()
    {
        $user1 = UserConfig::createTestUser();
        $user2 = UserConfig::createTestUser();


        Task::factory()->count(2)->create(['user_id' => $user1->id]);
        Task::factory()->count(3)->create(['user_id' => $user2->id]);

        $tokenResponse = UserConfig::createTokenAuth($user1 , $this);
        $token = UserConfig::getToken($tokenResponse);


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson("/api/tasks?user_id={$user1->id}");

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    /** @test */
    public function it_can_filter_tasks_by_completion_date()
    {
        $user = UserConfig::createTestUser();


        $task1 = Task::factory()->create([
            'user_id' => $user->id,
            'completed_at' => now()->subDays(5)
        ]);
        $task2 = Task::factory()->create([
            'user_id' => $user->id,
            'completed_at' => now()->subDays(3)
        ]);
        $task3 = Task::factory()->create([
            'user_id' => $user->id,
            'completed_at' => now()->subDays(1)
        ]);

        $tokenResponse = UserConfig::createTokenAuth($user , $this);
        $token = UserConfig::getToken($tokenResponse);


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/tasks?completed_from=' . now()->subDays(4)->format('Y-m-d') .
            '&completed_to=' . now()->subDays(2)->format('Y-m-d'));

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    /** @test */
    public function it_can_filter_tasks_by_multiple_parameters()
    {
        $user = UserConfig::createTestUser();
        $otherUser = UserConfig::createTestUser();


        Task::factory()->create([
            'title' => 'Task 1',
            'status' => 'planned',
            'user_id' => $user->id,
            'completed_at' => now()->subDays(2)
        ]);
        Task::factory()->create([
            'title' => 'Task 2',
            'status' => 'in_progress',
            'user_id' => $user->id,
            'completed_at' => now()->subDays(1)
        ]);
        Task::factory()->create([
            'title' => 'Task 3',
            'status' => 'planned',
            'user_id' => $otherUser->id,
            'completed_at' => now()->subDays(3)
        ]);

        $tokenResponse = UserConfig::createTokenAuth($user , $this);
        $token = UserConfig::getToken($tokenResponse);


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/tasks?status=planned&user_id=' . $user->id .
            '&completed_from=' . now()->subDays(5)->format('Y-m-d') .
            '&completed_to=' . now()->subDays(1)->format('Y-m-d'));

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['title' => 'Task 1']);
    }

    /** @test */
    public function it_validates_filter_parameters()
    {
        $user = UserConfig::createTestUser();
        $tokenResponse = UserConfig::createTokenAuth($user , $this);
        $token = UserConfig::getToken($tokenResponse);


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/tasks?status=invalid_status');


        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/tasks?completed_from=2023-01-01&completed_to=2022-12-31');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['completed_to']);


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/tasks?user_id=999');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['user_id']);
    }

    /** @test */
    public function it_requires_authentication_to_retrieve_tasks()
    {
        $response = $this->getJson('/api/tasks');

        $response->assertStatus(401);
    }


}
