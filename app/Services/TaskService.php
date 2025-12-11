<?php

namespace App\Services;

use App\Repositories\Interface\ITaskRepository;

use App\Models\Task;
use App\Services\Interface\ITaskService;
use Illuminate\Pagination\LengthAwarePaginator;


class TaskService implements  ITaskService
{
    protected ITaskRepository $taskRepository;


    public function __construct(ITaskRepository $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

    public function getFilteredTasks(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->taskRepository->getFilteredTasks($filters, $perPage);
    }

    public function existsById(int $id): bool
    {
        return $this->taskRepository->existsById($id);
    }

    public function createTask(array $data): Task
    {
        return $this->taskRepository->create($data);
    }


    public function updateTask(int $id, array $data): ?Task
    {
        $task = $this->taskRepository->find($id);
        if ($task) {
            $task->update($data);
        }
        return $task;
    }


    public function deleteTask(int $id): bool
    {
        return $this->taskRepository->delete($id);
    }

    public function getTaskById(int $id): ?Task
    {
        return  $this->taskRepository->find($id);
    }


}
