<?php

namespace App\Filament\Widgets;

use App\Models\MediaFile;
use App\Models\MedicalRecord;
use App\Models\Patient;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalPatients = Patient::count();
        $totalVisits = MedicalRecord::count();
        $recentVisits = MedicalRecord::where('visit_date', '>=', now()->subDays(30))->count();
        $totalUploads = MediaFile::count();

        return [
            Stat::make('Total Patients', $totalPatients)
                ->description('Registered patients')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->chart([7, 3, 4, 5, 6, 3, 5]),

            Stat::make('Total Visits', $totalVisits)
                ->description("{$recentVisits} in last 30 days")
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('success')
                ->chart([3, 5, 7, 4, 6, 8, 5]),

            Stat::make('Total Uploads', $totalUploads)
                ->description('Files stored in S3')
                ->descriptionIcon('heroicon-m-cloud-arrow-up')
                ->color('info')
                ->chart([2, 4, 6, 3, 5, 7, 4]),
        ];
    }
}
