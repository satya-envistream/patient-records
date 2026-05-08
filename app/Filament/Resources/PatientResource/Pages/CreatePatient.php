<?php

namespace App\Filament\Resources\PatientResource\Pages;

use App\Filament\Resources\PatientResource;
use App\Models\ActivityLog;
use App\Models\Patient;
use Filament\Resources\Pages\CreateRecord;

class CreatePatient extends CreateRecord
{
    protected static string $resource = PatientResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['patient_id'] = Patient::generatePatientId();

        return $data;
    }

    protected function afterCreate(): void
    {
        ActivityLog::log('created', "Patient {$this->record->name} ({$this->record->patient_id}) registered", $this->record);
    }
}
