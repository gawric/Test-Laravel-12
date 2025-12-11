<?php

namespace App\Repositories;

use App\Models\ApiToken;
use App\Repositories\Base\BaseRepository;
use App\Repositories\Interface\IApiTokenRepository;

class ApiTokenRepository extends BaseRepository implements IApiTokenRepository
{
    public function __construct(ApiToken $model)
    {
        parent::__construct($model);
    }

    public function findByToken(string $token): ?ApiToken
    {
        return $this->findBy('token', $token);
    }

    public function deleteByToken(string $token): bool
    {
        return $this->model->where('token', $token)->delete() > 0;
    }
}
