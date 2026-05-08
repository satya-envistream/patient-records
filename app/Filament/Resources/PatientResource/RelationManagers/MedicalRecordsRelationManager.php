<?php

namespace App\Filament\Resources\PatientResource\RelationManagers;

use App\Models\ActivityLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class MedicalRecordsRelationManager extends RelationManager
{
    protected static string $relationship = 'medicalRecords';

    protected static ?string $title = 'Medical Records';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DatePicker::make('visit_date')
                    ->default(now())
                    ->required(),

                Forms\Components\TextInput::make('diagnosis')
                    ->maxLength(255),

                Forms\Components\Textarea::make('prescription')
                    ->rows(4)
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('doctor_remarks')
                    ->rows(3)
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('notes')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('visit_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('diagnosis')
                    ->limit(50)
                    ->searchable(),

                Tables\Columns\TextColumn::make('media_files_count')
                    ->counts('mediaFiles')
                    ->label('Files')
                    ->badge(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('visit_date', 'desc')
            ->filters([])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->after(function ($record) {
                        ActivityLog::log('created', "Medical record added for visit on {$record->visit_date->format('M d, Y')}", $record);
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('upload_files')
                    ->label('Upload Files')
                    ->icon('heroicon-o-paper-clip')
                    ->url(fn ($record) => route('filament.admin.resources.medical-records.edit', $record)),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
