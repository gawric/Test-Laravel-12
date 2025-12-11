<?php

namespace App\Utils;

use Illuminate\Http\JsonResponse;

class ApiResponse
{

    public function error(string $errorName, string $code, int $httpCode): JsonResponse
    {
        return response()->json([
            'error' => [
                'message' => $errorName,
                'code' => $code,
            ]
        ], $httpCode);
    }


    public function success($data, string $message = 'Success', int $httpCode = 200): JsonResponse
    {
        if ($data instanceof \Illuminate\Pagination\LengthAwarePaginator) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $data->items(),
                'pagination' => [
                    'total' => $data->total(),
                    'per_page' => $data->perPage(),
                    'current_page' => $data->currentPage(),
                    'last_page' => $data->lastPage(),
                    'from' => $data->firstItem(),
                    'to' => $data->lastItem(),
                ]
            ], $httpCode);
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $httpCode);
    }




}
