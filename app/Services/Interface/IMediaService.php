<?php

namespace App\Services\Interface;

use App\Models\Task;

interface IMediaService
{
    public function processMedia(array $mediaData): array;
    public function attachMediaToTask(Task $task , array $mediaData);
}
