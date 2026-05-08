<?php

namespace App\Filament\Widgets;

use App\Models\MediaFile;
use Filament\Widgets\ChartWidget;

class UploadStatsWidget extends ChartWidget
{
    protected static ?string $heading = 'Uploads by Type';

    protected static ?int $sort = 4;

    protected function getData(): array
    {
        $images = MediaFile::whereIn('file_type', ['jpg', 'jpeg', 'png', 'webp'])->count();
        $videos = MediaFile::whereIn('file_type', ['mp4', 'mov', 'webm'])->count();
        $documents = MediaFile::whereIn('file_type', ['pdf', 'docx'])->count();

        return [
            'datasets' => [
                [
                    'label' => 'Files',
                    'data' => [$images, $videos, $documents],
                    'backgroundColor' => ['#10B981', '#3B82F6', '#F59E0B'],
                ],
            ],
            'labels' => ['Images', 'Videos', 'Documents'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
