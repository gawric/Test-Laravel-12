<?php

namespace App\Http\Controllers\Api;

use App\Enums\ApiErrorCodes;
use App\Enums\HttpStatusCodes;
use App\Enums\Messages;
use App\Exceptions\DatabaseException;
use App\Exceptions\IncorrectCredentialsException;
use App\Facades\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TokenCreateRequest;
use App\Services\Interface\ITokenService;


class TokenController extends Controller
{

    public function __construct(
        protected ITokenService $tokenService
    ) {}

    public function create(TokenCreateRequest $request)
    {
        try{
            if (!auth()->attempt($request->only('email', 'password'))) {
                throw new IncorrectCredentialsException(Messages::INCORRECT_CREDENTIALS->value);
            }

            $user = auth()->user();
            $apiToken = $this->tokenService->generateForUser($user, 30);

            $data = [
                'token' => $apiToken->token,
                'expires_at' => $apiToken->expires_at,
            ];

            return ApiResponse::success(
                $data ,
                Messages::TOKEN_CREATE_SUCCESS_FULLY->value,
                HttpStatusCodes::CREATED->value
            );

        }catch (IncorrectCredentialsException $e){
            return $e->render();
        }

    }


}
