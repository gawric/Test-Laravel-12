<?php

namespace App\Enums;

enum Messages: string
{

    case TOKEN_CREATE_SUCCESS_FULLY = 'Токен успешно сгенерирован';
    case TOKEN_NOT_PROVIDED = 'Токен не предоставлен';
    case INVALID_TOKEN = 'Неверный или истекший токен';
    case USER_NOT_FOUND = 'Пользователь не найден';
    case INCORRECT_CREDENTIALS = 'Неверные учетные данные';
    case TASKS_RETRIEVED_SUCCESS_FULLY = "Задачи успешно получены";
    case TASK_CREATED_SUCCESS_FULLY  = "Задача успешно создана";
    case TASK_UPDATE_SUCCESS_FULLY  = "Задача успешно обновлена";
    case TASK_DELETE_SUCCESS_FULLY  = "Задача успешно удалена";
    case TASK_RETRIEVED_SUCCESS_FULLY = "Задача успешно получена";
    case TASK_NOT_FOUND = "Задача не найдена";

    case TASK_MEDIA_NOT_FOUND = "Вложение не найденно";

    case TASK_MEDIA_ERROR = "Операция с носителем не удалась";
    case TASK_MEDIA_ERROR_UPLOAD = "Не удалось загрузить файл";
    case TASK_MEDIA_MAX_SIZE = "Файл превышает максимальный размер 10MB";

    case TASK_MEDIA_NO_SUPPORT = "Неподдерживаемый тип файла. Разрешены: изображения, PDF, Word документы и текстовые файлы";
    case TASK_MEDIA_DELETE_SUCCESS_FULLY = "Мультимедийный файл (media file) был удален без ошибок";
    case TASK_MEDIA_RETRIEVED_SUCCESS_FULLY = "Мультимедийный файл (media file) получен успешно";
    case TASK_MEDIA_UPLOAD_SUCCESS_FULLY = "Мультимедийный файл (media file) загружен успешно";
    case TASK_INVALID_MEDIA_DATA = "Неверные медиаданные";
    case TASK_FAILED_CREATE =  "Не удалось создать задачу";

    case TASK_FAILED_UPDATE =  "Не удалось обновить задачу";
    case TASK_SAVE_DATABASE_ERROR  = "Ошибка записи в базу данных";

    case INTERNAL_SERVER_ERROR = "Произошла непредвиденная ошибка";
    case VALIDATION_ERROR = "Ошибка проверки данных";
    case INVALID_TASK_ID = "Неверный идентификатор задачи";
    case INVALID_CREATE_TEMPORARY_FILE = 'Не удалось создать временный файл';
    case FAILED_WRITE_CONTENT = "Не удалось записать содержимое файла";
    case FAILED_DETERMINE_FILE_SIZE = "Не удалось определить размер файла";
    case INVALID_BASE64_CONTENT = "Недопустимое содержимое base64";
    case UNSUPPORTED_FILE_TYPE = "Неподдерживаемый тип файла";
    case FAILED_PROCESS_MEDIA = "Не удалось обработать медиафайл";

}
