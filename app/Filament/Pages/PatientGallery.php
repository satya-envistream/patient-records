<?php

namespace App\Filament\Pages;

use App\Models\MediaFile;
use Filament\Pages\Page;

class PatientGallery extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'Media';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Image Gallery';

    protected static string $view = 'filament.pages.patient-gallery';

    public function getImages(): array
    {
        return MediaFile::whereIn('file_type', ['jpg', 'jpeg', 'png', 'webp'])
            ->with('medicalRecord.patient')
            ->latest()
            ->limit(50)
            ->get()
            ->map(fn ($file) => [
                'id' => $file->id,
                'file_name' => $file->file_name,
                'file_url' => $file->file_url,
                'patient_name' => $file->medicalRecord->patient->name ?? 'Unknown',
                'patient_id' => $file->medicalRecord->patient->patient_id ?? '',
                'date' => $file->created_at->format('M d, Y'),
                'description' => $file->description,
            ])
            ->toArray();
    }
}
