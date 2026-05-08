<?php

namespace App\Filament\Widgets;

use App\Models\Patient;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestPatientsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Latest Patients';

    public function table(Table $table): Table
    {
        return $table
            ->query(Patient::query()->latest()->limit(5))
            ->columns([
                Tables\Columns\TextColumn::make('patient_id')
                    ->label('ID')
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone'),
                Tables\Columns\TextColumn::make('blood_group')
                    ->badge()
                    ->color('danger'),
                Tables\Columns\TextColumn::make('registration_date')
                    ->date(),
            ])
            ->paginated(false);
    }
}
