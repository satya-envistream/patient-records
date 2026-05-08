<?php

namespace App\Filament\Pages;

use App\Models\MediaFile;
use Filament\Pages\Page;

class VideoLibrary extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-video-camera';

    protected static ?string $navigationGroup = 'Media';

    protected static ?int $navigationSort = 4;

    protected static ?string $title = 'Video Library';

    protected static string $view = 'filament.pages.video-library';

    public function getVideos(): array
    {
        return MediaFile::whereIn('file_type', ['mp4', 'mov', 'webm'])
            ->with('medicalRecord.patient')
            ->latest()
            ->limit(50)
            ->get()
            ->map(fn ($file) => [
                'id' => $file->id,
                'file_name' => $file->file_name,
                'file_url' => $file->file_url,
                'file_type' => $file->file_type,
                'patient_name' => $file->medicalRecord->patient->name ?? 'Unknown',
                'patient_id' => $file->medicalRecord->patient->patient_id ?? '',
                'date' => $file->created_at->format('M d, Y'),
                'description' => $file->description,
            ])
            ->toArray();
    }
}
