<?php

namespace App\Repositories;

use App\Models\Task;
use App\Repositories\Base\BaseRepository;

use App\Repositories\Interface\ITaskRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskRepository extends BaseRepository implements ITaskRepository
{
    public function __construct(Task $model)
    {
        parent::__construct($model);
    }

    public function getFilteredTasks(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        $this->applyFilters($query, $filters);

        return $query->latest()->paginate($perPage);
    }

    protected function applyFilters($query, array $filters): void
    {
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        $this->applyDateFilters($query, $filters);
    }

    protected function applyDateFilters($query, array $filters): void
    {
        match (true) {
            isset($filters['completed_from'], $filters['completed_to']) =>
            $query->whereBetween('completed_at', [
                $filters['completed_from'],
                $filters['completed_to']
            ]),
            isset($filters['completed_from']) =>
            $query->where('completed_at', '>=', $filters['completed_from']),
            isset($filters['completed_to']) =>
            $query->where('completed_at', '<=', $filters['completed_to']),
            default => null
        };
    }


}
