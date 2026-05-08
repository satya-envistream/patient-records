<?php

namespace App\Filament\Resources\MedicalRecordResource\Pages;

use App\Filament\Resources\MedicalRecordResource;
use App\Models\ActivityLog;
use Filament\Resources\Pages\CreateRecord;

class CreateMedicalRecord extends CreateRecord
{
    protected static string $resource = MedicalRecordResource::class;

    protected function afterCreate(): void
    {
        ActivityLog::log('created', "Medical record added for patient {$this->record->patient->name}", $this->record);
    }
}
