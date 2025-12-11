<?php

namespace App\Repositories\Interface;

use Illuminate\Pagination\LengthAwarePaginator;

interface ITaskRepository
{
    public function getFilteredTasks(array $filters, int $perPage = 15): LengthAwarePaginator;
}
