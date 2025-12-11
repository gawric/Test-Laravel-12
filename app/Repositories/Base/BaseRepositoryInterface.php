<?php

namespace App\Repositories\Base;

interface BaseRepositoryInterface
{
    public function find(int $id);
    public function findBy(string $field, $value);
    public function create(array $data);
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function all();
}
