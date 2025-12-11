<?php

namespace App\Http\Requests\Api;

use App\Enums\Messages;
use App\Exceptions\InvalidMediaException;
use App\Rules\Base64Rule;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\TaskStatus;
use Illuminate\Validation\Rule;

class TaskStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string', Rule::in(TaskStatus::values())],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'media' => ['nullable', 'array'],
            'media.name' => ['required_with:media', 'string', 'max:255'],
            'media.content' => ['required_with:media', 'string', new Base64Rule],
            'media.mime_type' => ['required_with:media', 'string'],
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Название задачи обязательно.',
            'title.string' => 'Название должно быть строкой.',
            'title.max' => 'Название не должно превышать 255 символов.',
            'description.string' => 'Описание должно быть строкой.',
            'status.required' => 'Статус обязателен.',
            'status.string' => 'Статус должен быть строкой.',
            'status.in' => 'Выбранный статус недействителен.',
            'user_id.required' => 'ID пользователя обязателен.',
            'user_id.integer' => 'ID пользователя должен быть числом.',
            'user_id.exists' => 'Выбранный пользователь не существует.',
            'media.array' => 'Медиа должно быть массивом.',
            'media.name.required_with' => 'Название файла обязательно при загрузке медиа.',
            'media.name.string' => 'Название файла должно быть строкой.',
            'media.name.max' => 'Название файла не должно превышать 255 символов.',
            'media.content.required_with' => 'Содержимое файла обязательно при загрузке медиа.',
            'media.content.string' => 'Содержимое файла должно быть строкой.',
            'media.content.base64' => 'Содержимое файла должно быть в формате base64.',
            'media.mime_type.required_with' => 'Тип MIME файла обязателен при загрузке медиа.',
            'media.mime_type.string' => 'Тип MIME файла должен быть строкой.',
        ];
    }




    public function validated($key = null, $default = null)
    {
        $data = parent::validated($key, $default);

        if (isset($data['media']['content'])) {
            $decoded = base64_decode($data['media']['content'], true);
            if ($decoded === false) {
                throw new InvalidMediaException(Messages::INVALID_BASE64_CONTENT->value);
            }
            $data['media']['content'] = $decoded;
        }

        return $data;
    }
}
