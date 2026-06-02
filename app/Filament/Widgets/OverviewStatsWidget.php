<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\UserProgress;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OverviewStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = -5;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $todayGames = UserProgress::whereDate('completed_at', today())->count();
        $todayPoints = (int) UserProgress::whereDate('completed_at', today())->sum('points_awarded');
        $activeUsers = User::where('is_enabled', true)->count();
        $weekGames = UserProgress::where('completed_at', '>=', now()->subDays(7))->count();

        return [
            Stat::make('المستخدمون النشطون', $activeUsers)
                ->description('حسابات مفعّلة')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary')
                ->chart([3, 5, 4, 6, 5, 7, $activeUsers]),

            Stat::make('ألعاب اليوم', $todayGames)
                ->description($weekGames.' خلال 7 أيام')
                ->descriptionIcon('heroicon-m-play')
                ->color('success')
                ->chart([1, 3, 2, 4, 3, 5, $todayGames]),

            Stat::make('نقاط اليوم', number_format($todayPoints))
                ->description('نقاط ممنوحة اليوم')
                ->descriptionIcon('heroicon-m-star')
                ->color('warning')
                ->chart([10, 20, 15, 30, 25, 40, max($todayPoints, 1)]),
        ];
    }
}
