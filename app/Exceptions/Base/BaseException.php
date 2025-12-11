<?php

namespace App\Exceptions\Base;

use App\Facades\ApiResponse;
use Exception;
use Illuminate\Http\JsonResponse;


abstract class BaseException extends Exception
{
    protected int $httpStatusCode;
    protected string $errorCode;
    protected string $errors;

    public function __construct($message = null, $errors = null)
    {
        parent::__construct($message ?: $this->getDefaultMessage());
        $this->errors = $message ?: $this->getDefaultMessage();
    }

    abstract protected function getDefaultMessage(): string;

    public function getHttpStatusCode(): int
    {
        return $this->httpStatusCode;
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function render(): JsonResponse
    {
        return ApiResponse::error(
            $this->errors,
            $this->errorCode,
            $this->httpStatusCode,
        );
    }
}
