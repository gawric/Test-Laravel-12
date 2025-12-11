<?php

namespace Tests\Feature;

use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use function PHPUnit\Framework\assertStringContainsString;

class TaskMediaApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();


        config()->set('database.default', 'mysql');
        config()->set('database.connections.mysql.database', 'laravel_db_test');


        Storage::fake('media');


        $this->user = User::factory()->create();
        $response = $this->postJson('/api/auth/login', [
            'email' => $this->user->email,
            'password' => 'password'
        ]);
        $this->token = $response->json('data.token');
    }

    /** @test */
    public function it_can_create_task_with_image_attachment()
    {

        $user = UserConfig::createTestUser();

        $response = UserConfig::createTokenAuth($user , $this);
        $response->assertStatus(201);


        $token = UserConfig::getToken($response);

        $image = UploadedFile::fake()->image('test-image.jpg', 100, 100);


        $imageContent = file_get_contents($image->getPathname());
        $base64Content = base64_encode($imageContent);

        $taskData = [
            'title' => 'Task with Image',
            'description' => 'This task has an image attachment',
            'status' => TaskStatus::PLANNED->value,
            'user_id' => $user->id,
            'media' => [
                'name' => $image->getClientOriginalName(),
                'content' => $base64Content,
                'mime_type' => $image->getMimeType(),
            ]
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'id',
                    'title',
                    'description',
                    'status',
                    'user_id',
                    'attachment',
                    'created_at',
                    'updated_at',
                ]
            ]);


        $responseData = $response->json('data');
        $this->assertArrayHasKey('attachment', $responseData);
        $this->assertNotNull($responseData['attachment']);
        $this->assertNotEmpty($responseData['attachment']);


        $this->assertDatabaseHas('tasks', [
            'title' => 'Task with Image',
            'user_id' => $user->id,
        ]);


        $task = Task::where('title', 'Task with Image')->first();
        $this->assertDatabaseHas('media', [
            'model_id' => $task->id,
            'model_type' => 'App\Models\Task',
            'collection_name' => 'attachments',
            'mime_type' => 'image/jpeg',
        ]);
    }


    /** @test */
    public function it_can_download_task_attachment_fake()
    {
        $user= UserConfig::createTestUser();

        $response = UserConfig::createTokenAuth($user , $this);
        $response->assertStatus(201);


        $token = UserConfig::getToken($response);


        $image = UploadedFile::fake()->image('test-image.jpg', 100, 100);



        $task = Task::factory()->create([
            'title' => 'Task with Image',
            'user_id' => $user->id,
        ]);


        $task->addMedia($image)->toMediaCollection('attachments');


        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'id',
                    'title',
                    'description',
                    'status',
                    'user_id',
                    'attachment',
                    'created_at',
                    'updated_at',
                ]
            ]);


        $attachmentUrl = $response->json('data.attachment');

        assertStringContainsString("test-image" , $attachmentUrl);
    }
}
