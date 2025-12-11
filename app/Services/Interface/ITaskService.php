<?php

namespace App\Services\Interface;

use App\Models\Task;
use Illuminate\Pagination\LengthAwarePaginator;

interface ITaskService
{
    public function getFilteredTasks(array $filters, int $perPage = 15): LengthAwarePaginator;
    public function existsById(int $id): bool;
    public function createTask(array $data): Task;
    public function updateTask(int $id, array $data): ?Task;

    public function deleteTask(int $id): bool;

    public function getTaskById(int $id): ?Task;
}
