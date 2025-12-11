<?php

namespace App\Models;

use App\Enums\TaskStatus;
use finfo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;


class Task extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'title',
        'description',
        'status',
        'completed_at',
        'user_id',
    ];

    protected $casts = [
        'status' => TaskStatus::class,
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function setStatusAttribute($value)
    {
        if (!in_array($value, TaskStatus::values())) {
            throw new \InvalidArgumentException("Invalid status: {$value}");
        }
        $this->attributes['status'] = $value;
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('attachments')
            ->singleFile()
            ->acceptsFile(function ($file) {
                try {

                    // - $file->name: filename
                    // - $file->size: file size
                    // - $file->mimeType: MIME type


                    $detectedMimeType = strtolower($file->mimeType);


                    $allowedMimeTypes = [
                        'image/jpeg',
                        'image/png',
                        'image/gif',
                        'image/webp',
                        'application/pdf',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'text/plain',
                    ];

                    return in_array($detectedMimeType, $allowedMimeTypes);
                } catch (\Exception $e) {
                    //\Log::error('File validation error: ' . $e->getMessage());
                    return false;
                }
            })
            ->useDisk('media') ;
    }


    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(368)
            ->height(232)
            ->sharpen(10)
            ->nonQueued();
    }
    public function getAttachmentUrlAttribute()
    {
        return $this->hasMedia('attachments')
            ? $this->getFirstMediaUrl('attachments')
            : null;
    }


    public function getAttachmentAttribute()
    {
        return $this->hasMedia('attachments')
            ? $this->getFirstMedia('attachments')
            : null;
    }


    public function getAttachmentNameAttribute()
    {
        return $this->hasMedia('attachments')
            ? $this->getFirstMedia('attachments')->file_name
            : null;
    }


    public function getAttachmentSizeAttribute()
    {
        return $this->hasMedia('attachments')
            ? $this->getFirstMedia('attachments')->size
            : null;
    }

    public function getAttachmentPath(): ?string
    {
        if (!$this->hasMedia('attachments')) {
            return null;
        }

        $media = $this->getFirstMedia('attachments');
        return $media->getPath();
    }


    public function getAttachmentPathOnDisk(string $disk = 'media'): ?string
    {
        $media = $this->getMedia('attachments', ['disk' => $disk])->first();

        if (!$media) {
            return null;
        }

        return $media->getPath();
    }
}
