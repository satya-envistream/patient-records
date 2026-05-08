<?php

namespace App\Filament\Resources\PatientResource\Pages;

use App\Filament\Resources\PatientResource;
use App\Models\Patient;
use Filament\Resources\Pages\Page;

class PatientTimeline extends Page
{
    protected static string $resource = PatientResource::class;

    protected static string $view = 'filament.resources.patient-resource.pages.patient-timeline';

    public Patient $record;

    public function getTitle(): string
    {
        return "Timeline - {$this->record->name}";
    }

    public function getBreadcrumb(): string
    {
        return 'Timeline';
    }

    public function getTimelineData(): array
    {
        $records = $this->record->medicalRecords()
            ->with('mediaFiles')
            ->orderByDesc('visit_date')
            ->get();

        return $records->map(function ($record) {
            return [
                'id' => $record->id,
                'visit_date' => $record->visit_date->format('M d, Y'),
                'diagnosis' => $record->diagnosis,
                'prescription' => $record->prescription,
                'doctor_remarks' => $record->doctor_remarks,
                'notes' => $record->notes,
                'media_files' => $record->mediaFiles->map(function ($file) {
                    return [
                        'id' => $file->id,
                        'file_name' => $file->file_name,
                        'file_type' => $file->file_type,
                        'file_url' => $file->file_url,
                        'thumbnail_url' => $file->thumbnail_url,
                        'category' => $file->getFileTypeCategory(),
                    ];
                }),
            ];
        })->toArray();
    }
}
