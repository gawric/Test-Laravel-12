<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class Base64Rule implements Rule
{

    public function passes($attribute, $value)
    {

        if (!is_string($value) || !preg_match('/^[a-zA-Z0-9\/\r\n+]*={0,2}$/', $value)) {
            return false;
        }

        $decoded = base64_decode($value, true);

        if ($decoded === false || empty($decoded)) {
            return false;
        }

        return true;
    }


    public function message()
    {
        return 'Атрибут :attribute` должен представлять собой допустимую строку, закодированную в формате Base64.';
    }
}
