<?php

namespace App\Services;

use App\Models\ApiToken;
use App\Models\User;
use App\Repositories\ApiTokenRepository;
use App\Repositories\Interface\IApiTokenRepository;
use App\Services\Interface\ITokenService;
use Illuminate\Support\Str;

class TokenService implements ITokenService
{

    public function __construct(protected IApiTokenRepository $apiTokenRepository) {}

    public function generateForUser(User $user, int $days = 30): ApiToken
    {
        do {
            $token = Str::random(64);
        } while ($this->apiTokenRepository->findByToken($token));

        return $this->apiTokenRepository->create([
            'user_id' => $user->id,
            'token' => $token,
            'expires_at' => now()->addDays($days),
        ]);
    }

    public function revoke(string $token): void
    {
        $this->apiTokenRepository->deleteByToken($token);
    }

    public function isValid(string $token): bool
    {
        $apiToken = $this->apiTokenRepository->findByToken($token);
        return $apiToken && $apiToken->isValid();
    }
}
