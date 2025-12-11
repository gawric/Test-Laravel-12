<?php

namespace App\Exceptions;

use App\Enums\ApiErrorCodes;
use App\Enums\HttpStatusCodes;
use App\Enums\Messages;
use App\Exceptions\Base\BaseException;
use Exception;

class MediaNotFoundException  extends BaseException
{
    protected int $httpStatusCode = HttpStatusCodes::NOT_FOUND->value;
    protected string $errorCode = ApiErrorCodes::TASK_MEDIA_NOT_FOUND->value;

    public function __construct(string $message = null)
    {
        parent::__construct($message);
    }
    protected function getDefaultMessage(): string
    {
        return Messages::TASK_MEDIA_NOT_FOUND->value;
    }
}
