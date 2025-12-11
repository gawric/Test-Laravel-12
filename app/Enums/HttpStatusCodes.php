<?php

namespace App\Enums;

enum HttpStatusCodes: int
{

    case CREATED = 201;
    case OK = 200;
    case UNAUTHORIZED = 401;
    case NOT_FOUND = 404;
    case UNPROCESSABLE_ENTITY = 422;
    case INTERNAL_SERVER_ERROR = 500;
}
