<?php

namespace App\Services;

use App\Enums\Messages;
use App\Exceptions\GenericException;
use App\Exceptions\MediaException;
use App\Models\Task;
use App\Services\Interface\IMediaService;
use finfo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;


class MediaService implements IMediaService
{
    private const MAX_FILE_SIZE = 10 * 1024 * 1024;

    private const ALLOWED_MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
        'audio/mpeg',
        'audio/wav',
        'audio/ogg',
        'audio/mp4',
        'video/mp4',
        'video/mpeg',
        'video/quicktime',
        'video/webm',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'text/plain'
    ];

    public function processMedia(array $mediaData): array
    {
        try {

            $content = $mediaData['content'];
            $extension = pathinfo($mediaData['name'], PATHINFO_EXTENSION) ?: 'bin';
            $fileName = Str::uuid() . '.' . $extension;


            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $detectedMimeType = $finfo->buffer($content);


            if (!in_array($detectedMimeType, self::ALLOWED_MIME_TYPES)) {
                throw new MediaException(Messages::UNSUPPORTED_FILE_TYPE->value . $detectedMimeType);
            }

            return [
                'content' => $content,
                'name' => $fileName,
                'original_name' => $mediaData['name'],
                'mime_type' => $detectedMimeType,
            ];
        } catch (\Exception $e) {
            throw new MediaException(Messages::FAILED_PROCESS_MEDIA->value. $e->getMessage());
        }
    }
    public function attachMediaToTask(Task $task , array $mediaData)
    {
        try {
            $tempPath = tempnam(sys_get_temp_dir(), 'task_media_');
            if ($tempPath === false) {
                throw new GenericException(Messages::INVALID_CREATE_TEMPORARY_FILE->value);
            }

            $bytesWritten = file_put_contents($tempPath, $mediaData['content']);
            if ($bytesWritten === false) {
                unlink($tempPath);
                throw new GenericException(Messages::FAILED_WRITE_CONTENT->value);
            }


            $fileSize = filesize($tempPath);
            if ($fileSize === false) {
                unlink($tempPath);
                throw new GenericException(Messages::FAILED_DETERMINE_FILE_SIZE->value);
            }


            if ($fileSize > self::MAX_FILE_SIZE) {
                unlink($tempPath);
                throw new GenericException(Messages::TASK_MEDIA_MAX_SIZE->value);
            }


            if (!in_array($mediaData['mime_type'], self::ALLOWED_MIME_TYPES)) {
                unlink($tempPath);
                throw new MediaException(Messages::TASK_MEDIA_NO_SUPPORT->value);
            }

            $file  = $this->createUploadFile($tempPath , $mediaData , $fileSize);
            $task->addMedia($file)
                ->usingFileName($mediaData['name'])
                ->toMediaCollection('attachments');

            $this->removeTemp($tempPath);
        } catch (\Exception $e) {
            $this->removeTemp($tempPath);
            throw new GenericException($e);
        }
    }

    private function createUploadFile($tempPath , $mediaData , $fileSize): UploadedFile
    {
        return new UploadedFile(
            $tempPath,
            $mediaData['name'],
            $mediaData['mime_type'],
            $fileSize,
            UPLOAD_ERR_OK,
            true
        );
    }
    private function removeTemp(string $tempPath)
    {
        if (isset($tempPath) && file_exists($tempPath)) {
            unlink($tempPath);
        }
    }
}
