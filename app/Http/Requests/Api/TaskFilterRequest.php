<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\TaskStatus;

class TaskFilterRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        return [
            'status' => 'sometimes|string|in:' . implode(',', TaskStatus::values()),
            'user_id' => 'sometimes|integer|exists:users,id',
            'completed_from' => 'sometimes|date',
            'completed_to' => 'sometimes|date|after_or_equal:completed_from',
            'per_page' => 'sometimes|integer|min:1|max:100'
        ];
    }


    public function messages()
    {
        return [
            'status.in' => 'Выбранный статус недействителен.',
            'user_id.exists' => 'Выбранный пользователь не существует.',
            'completed_to.after_or_equal' => 'Дата окончания должна быть позже или равна дате начала.',
            'per_page.max' => 'Значение на страницу не должно быть больше 100.',
        ];
    }
}
