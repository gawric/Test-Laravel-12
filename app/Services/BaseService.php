<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

abstract class BaseService
{

    protected $model;


    public function __construct(Model $model)
    {
        $this->model = $model;
    }


    public function all(): Collection
    {
        return $this->model->all();
    }


    public function create(array $data): Model
    {
        return $this->model->create($data);
    }


    public function find(int $id): ?Model
    {
        return $this->model->find($id);
    }


    public function findOrFail(int $id): Model
    {
        return $this->model->findOrFail($id);
    }


    public function update($modelOrId, array $data): Model
    {
        $model = $modelOrId instanceof Model ? $modelOrId : $this->model->findOrFail($modelOrId);
        $model->update($data);
        return $model;
    }


    public function delete($modelOrId): ?bool
    {
        $model = $modelOrId instanceof Model ? $modelOrId : $this->model->findOrFail($modelOrId);
        return $model->delete();
    }
}
