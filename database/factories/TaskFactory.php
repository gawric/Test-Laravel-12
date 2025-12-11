<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{

    protected $model = Task::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence,
            'description' => $this->faker->paragraph,
            'status' => $this->faker->randomElement(['planned', 'in_progress', 'done']),
            'user_id' => User::factory(),
            'completed_at' => $this->faker->optional()->dateTime,
            'attachment' => $this->faker->optional()->url,
        ];
    }
}
