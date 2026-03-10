<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Responses\ApiResponse;

class TaskController extends Controller
{
    use ApiResponse;

    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index()
    {
        $tasks = $this->taskService->all();
        return $this->success($tasks, __('messages.tasks_retrieved'));
    }


    public function store(StoreTaskRequest $request)
    {
        $task = $this->taskService->create($request->validated());
        return $this->created($task, __('messages.task_created'));
    }


    public function show(Task $task)
    {
        return $this->success($task, __('messages.task_retrieved'));
    }


    public function update(UpdateTaskRequest $request, Task $task)
    {
        $updatedTask = $this->taskService->update($task, $request->validated());
        return $this->success($updatedTask, __('messages.task_updated'));
    }


    public function destroy(Task $task)
    {
        $this->taskService->delete($task);
        return $this->noContent();
    }
}
