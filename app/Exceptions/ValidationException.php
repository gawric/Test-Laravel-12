<?php

namespace App\Exceptions;

use App\Enums\ApiErrorCodes;
use App\Enums\HttpStatusCodes;
use App\Enums\Messages;
use App\Exceptions\Base\BaseException;

class ValidationException extends BaseException
{
    protected int $httpStatusCode = HttpStatusCodes::UNPROCESSABLE_ENTITY->value;
    protected string $errorCode = ApiErrorCodes::TASK_VALIDATION_ERROR->value;

    public function __construct(string $message = null)
    {
        parent::__construct($message);
    }

    protected function getDefaultMessage(): string
    {
        return Messages::VALIDATION_ERROR->value;
    }
}
