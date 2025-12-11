<?php

namespace App\Services\Interface;

use App\Models\ApiToken;
use App\Models\User;

interface ITokenService
{
    public function generateForUser(User $user, int $days = 30): ApiToken;
    public function revoke(string $token): void;
}
