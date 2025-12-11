<?php

namespace App\Http\Middleware;

use App\Enums\ApiErrorCodes;
use App\Enums\HttpStatusCodes;
use App\Enums\Messages;
use App\Facades\ApiResponse;
use App\Repositories\ApiTokenRepository;
use App\Repositories\UserRepository;
use Closure;
use Illuminate\Http\Request;

class TokenAuthenticate
{
    protected UserRepository $userRepository;
    protected ApiTokenRepository $apiTokenRepository;


    public function __construct(UserRepository $userRepository, ApiTokenRepository $apiTokenRepository)
    {
        $this->userRepository = $userRepository;
        $this->apiTokenRepository = $apiTokenRepository;
    }

    public function handle(Request $request, Closure $next)
    {
        try {
            $token = $request->bearerToken() ?? $request->query('api_token');

            if (!$token) {
                return ApiResponse::error(
                    Messages::TOKEN_NOT_PROVIDED->value,
                    ApiErrorCodes::ERROR_NOT_DEFINED->value,
                    HttpStatusCodes::UNAUTHORIZED->value
                );
            }


            $apiToken = $this->apiTokenRepository->findByToken($token);

            if (!$apiToken || !$apiToken->isValid()) {
                return ApiResponse::error(
                    Messages::INVALID_TOKEN->value,
                    ApiErrorCodes::TOKEN_INVALID->value,
                    HttpStatusCodes::UNAUTHORIZED->value
                );
            }


            $user = $this->userRepository->find($apiToken->user_id);

            if (!$user) {
                return ApiResponse::error(
                    Messages::USER_NOT_FOUND->value,
                    ApiErrorCodes::ERROR_NOT_DEFINED->value,
                    HttpStatusCodes::UNAUTHORIZED->value
                );
            }

            auth()->login($user);

            return $next($request);
        } catch (\Exception $e) {
            return ApiResponse::error(
                'Authentication error',
                ApiErrorCodes::ERROR_NOT_DEFINED->value,
                HttpStatusCodes::INTERNAL_SERVER_ERROR->value
            );
        }

    }
}
