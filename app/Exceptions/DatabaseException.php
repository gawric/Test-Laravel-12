<?php

namespace App\Exceptions;

use App\Enums\ApiErrorCodes;
use App\Enums\HttpStatusCodes;
use App\Enums\Messages;
use App\Exceptions\Base\BaseException;

class DatabaseException extends BaseException
{
    protected int $httpStatusCode = HttpStatusCodes::INTERNAL_SERVER_ERROR->value;
    protected string $errorCode = ApiErrorCodes::TASK_DATABASE_ERROR->value;

    public function __construct(string $message = null)
    {
        parent::__construct($message);
    }
    protected function getDefaultMessage(): string
    {
        return Messages::TASK_SAVE_DATABASE_ERROR->value;
    }
}
