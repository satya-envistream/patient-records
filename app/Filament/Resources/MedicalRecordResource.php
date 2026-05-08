<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MedicalRecordResource\Pages;
use App\Filament\Resources\MedicalRecordResource\RelationManagers;
use App\Models\MedicalRecord;
use App\Models\Patient;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MedicalRecordResource extends Resource
{
    protected static ?string $model = MedicalRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Patient Management';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Visit Details')
                    ->schema([
                        Forms\Components\Select::make('patient_id')
                            ->relationship('patient', 'name')
                            ->getOptionLabelFromRecordUsing(fn (Patient $record) => "{$record->name} ({$record->patient_id})")
                            ->searchable(['name', 'patient_id', 'phone'])
                            ->preload()
                            ->required(),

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
                    ])->columns(2),

                Forms\Components\Section::make('Media Files')
                    ->schema([
                        Forms\Components\Repeater::make('mediaFiles')
                            ->relationship()
                            ->schema([
                                Forms\Components\FileUpload::make('file_url')
                                    ->label('File')
                                    ->disk('s3')
                                    ->directory('medical-files')
                                    ->visibility('private')
                                    ->acceptedFileTypes([
                                        'image/jpeg', 'image/png', 'image/webp',
                                        'video/mp4', 'video/quicktime', 'video/webm',
                                        'application/pdf',
                                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                    ])
                                    ->maxSize(102400)
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                                        if ($state) {
                                            $file = is_array($state) ? reset($state) : $state;
                                            $extension = pathinfo($file, PATHINFO_EXTENSION);
                                            $set('file_name', basename($file));
                                            $set('file_type', strtolower($extension));
                                            $mimeTypes = [
                                                'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
                                                'png' => 'image/png', 'webp' => 'image/webp',
                                                'mp4' => 'video/mp4', 'mov' => 'video/quicktime',
                                                'webm' => 'video/webm', 'pdf' => 'application/pdf',
                                                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                            ];
                                            $set('mime_type', $mimeTypes[strtolower($extension)] ?? 'application/octet-stream');
                                        }
                                    }),

                                Forms\Components\Hidden::make('file_name'),
                                Forms\Components\Hidden::make('file_type'),
                                Forms\Components\Hidden::make('mime_type'),
                                Forms\Components\Hidden::make('file_size')->default(0),

                                Forms\Components\TextInput::make('description')
                                    ->placeholder('Brief description of the file'),
                            ])
                            ->columns(1)
                            ->defaultItems(0)
                            ->addActionLabel('Add File')
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['file_name'] ?? 'New File'),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('patient.name')
                    ->label('Patient')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('patient.patient_id')
                    ->label('Patient ID')
                    ->searchable()
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('visit_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('diagnosis')
                    ->limit(40)
                    ->searchable(),

                Tables\Columns\TextColumn::make('media_files_count')
                    ->counts('mediaFiles')
                    ->label('Files')
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('visit_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('patient')
                    ->relationship('patient', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\MediaFilesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMedicalRecords::route('/'),
            'create' => Pages\CreateMedicalRecord::route('/create'),
            'view' => Pages\ViewMedicalRecord::route('/{record}'),
            'edit' => Pages\EditMedicalRecord::route('/{record}/edit'),
        ];
    }
}
