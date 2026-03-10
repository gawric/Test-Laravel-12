<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

trait ApiResponse
{

    protected function success(
        $data,
        string $message = '',
        int $code = ResponseAlias::HTTP_OK
        ): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $code);
    }


    protected function error(
        string $message,
        int $code = ResponseAlias::HTTP_BAD_REQUEST,
        $data = null
        ): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'data' => $data,
        ], $code);
    }


    protected function created($data, ?string $message = null): JsonResponse
    {
        $message = $message ?? __('messages.resource_created');
        return $this->success($data, $message, ResponseAlias::HTTP_CREATED);
    }


    protected function noContent(): JsonResponse
    {
        return response()->json(null, ResponseAlias::HTTP_NO_CONTENT);
    }
}
