<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UpcomingRemindersWidget extends BaseWidget
{
    protected ?string $pollingInterval = '30s';

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $overdue = Project::overdueServices()->count();

        $today = Project::dueToday()->count();

        $upcoming7Days = Project::withActiveReminders()
            ->where('next_service_date', '>', today())
            ->where('next_service_date', '<=', now()->addDays(7))
            ->count();

        $upcoming30Days = Project::withActiveReminders()
            ->where('next_service_date', '>', today())
            ->where('next_service_date', '<=', now()->addDays(30))
            ->count();

        return [
            Stat::make('Gecikmiş', $overdue)
                ->description('Tarihi geçmiş temizlikler')
                ->descriptionIcon('heroicon-o-exclamation-triangle')
                ->color('danger'),

            Stat::make('Bugün', $today)
                ->description('Bugün yapılması gereken')
                ->descriptionIcon('heroicon-o-clock')
                ->color($today > 0 ? 'danger' : 'success'),

            Stat::make('Bu Hafta', $upcoming7Days)
                ->description('7 gün içinde yapılacak')
                ->descriptionIcon('heroicon-o-calendar')
                ->color($upcoming7Days > 0 ? 'warning' : 'success'),

            Stat::make('Bu Ay', $upcoming30Days)
                ->description('30 gün içinde yapılacak')
                ->descriptionIcon('heroicon-o-calendar-days')
                ->color('info'),
        ];
    }
}
