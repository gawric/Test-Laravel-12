<?php

namespace App\Repositories\Interface;

use App\Models\ApiToken;

interface IApiTokenRepository
{
    public function findByToken(string $token): ?ApiToken;
    public function deleteByToken(string $token): bool;
}
