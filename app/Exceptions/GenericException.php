<?php

namespace App\Exceptions;

use App\Enums\ApiErrorCodes;
use App\Enums\HttpStatusCodes;
use App\Enums\Messages;
use App\Exceptions\Base\BaseException;

class GenericException extends BaseException
{
    protected int $httpStatusCode = HttpStatusCodes::INTERNAL_SERVER_ERROR->value;
    protected string $errorCode = ApiErrorCodes::ERROR_NOT_DEFINED->value;

    public function __construct(string $message = null)
    {
        parent::__construct($message);
    }
    protected function getDefaultMessage(): string
    {
        return Messages::INTERNAL_SERVER_ERROR->value;
    }
}
