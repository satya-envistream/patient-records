<?php

namespace App\Filament\Resources\MedicalRecordResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class MediaFilesRelationManager extends RelationManager
{
    protected static string $relationship = 'mediaFiles';

    protected static ?string $title = 'Media Files';

    public function form(Form $form): Form
    {
        return $form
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
                    ->required()
                    ->columnSpanFull()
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
                    ->placeholder('Brief description of the file')
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('file_name')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('file_type')
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        in_array($state, ['jpg', 'jpeg', 'png', 'webp']) => 'success',
                        in_array($state, ['mp4', 'mov', 'webm']) => 'info',
                        in_array($state, ['pdf', 'docx']) => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('description')
                    ->limit(40),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\Action::make('preview')
                    ->icon('heroicon-o-eye')
                    ->url(fn ($record) => $record->file_url, shouldOpenInNewTab: true),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
