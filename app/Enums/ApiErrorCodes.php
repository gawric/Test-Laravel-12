<?php

namespace App\Enums;

enum ApiErrorCodes: string
{

    case ERROR_NOT_DEFINED = "";
    case INVALID_CREDENTIALS = 'AUTH_001';
    case TOKEN_NOT_PROVIDED = 'AUTH_002';
    case TOKEN_INVALID = 'AUTH_003';
    case TASK_NOT_FOUND = 'TASK_001';
    case TASK_VALIDATION_ERROR = 'TASK_002';
    case TASK_DATABASE_ERROR = 'TASK_003';
    case TASK_MEDIA_NOT_FOUND = 'TASK_004';
    case TASK_MEDIA_ERROR = 'TASK_005';
    case TASK_INVALID_MEDIA_DATA = 'TASK_006';
}
