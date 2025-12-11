<?php

namespace App\Exceptions;

use App\Enums\ApiErrorCodes;
use App\Enums\HttpStatusCodes;
use App\Enums\Messages;
use App\Exceptions\Base\BaseException;
use Exception;

class InvalidMediaException extends BaseException
{
    protected int $httpStatusCode = HttpStatusCodes::UNPROCESSABLE_ENTITY->value;
    protected string $errorCode = ApiErrorCodes::TASK_INVALID_MEDIA_DATA->value;

    public function __construct(string $message = null)
    {
        parent::__construct($message);
    }
    protected function getDefaultMessage(): string
    {
        return Messages::TASK_INVALID_MEDIA_DATA->value;
    }
}
