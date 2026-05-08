<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediaFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'medical_record_id',
        'file_name',
        'file_type',
        'mime_type',
        'file_url',
        'thumbnail_url',
        'file_size',
        'description',
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    public function medicalRecord(): BelongsTo
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    public function getFileTypeCategory(): string
    {
        return match ($this->file_type) {
            'jpg', 'jpeg', 'png', 'webp' => 'image',
            'mp4', 'mov', 'webm' => 'video',
            'pdf', 'docx' => 'document',
            default => 'other',
        };
    }
}
