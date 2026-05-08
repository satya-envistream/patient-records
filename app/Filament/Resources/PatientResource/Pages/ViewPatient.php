<?php

namespace App\Filament\Resources\PatientResource\Pages;

use App\Filament\Resources\PatientResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPatient extends ViewRecord
{
    protected static string $resource = PatientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\Action::make('timeline')
                ->label('View Timeline')
                ->icon('heroicon-o-clock')
                ->url(fn () => PatientResource::getUrl('timeline', ['record' => $this->record])),
        ];
    }
}
