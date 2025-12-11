<?php

namespace App\Exceptions;

use App\Enums\ApiErrorCodes;
use App\Enums\HttpStatusCodes;
use App\Enums\Messages;
use App\Exceptions\Base\BaseException;

class IncorrectCredentialsException extends BaseException
{
    protected int $httpStatusCode = HttpStatusCodes::UNAUTHORIZED->value;
    protected string $errorCode = ApiErrorCodes::INVALID_CREDENTIALS->value;

    public function __construct(string $message = null)
    {
        parent::__construct($message);
    }
    protected function getDefaultMessage(): string
    {
        return Messages::INTERNAL_SERVER_ERROR->value;
    }
}
