<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Game;
use App\Models\Path;
use App\Models\Question;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CatalogStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 0;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $pathCount = Path::count();
        $categoryCount = Category::count();
        $gameCount = Game::count();
        $publishedGames = Game::where('is_published', true)->count();
        $questionCount = Question::count();

        return [
            Stat::make('المسارات', $pathCount)
                ->description('مسارات المحتوى')
                ->descriptionIcon('heroicon-m-map')
                ->color('info')
                ->chart([2, 4, 3, 5, 4, 6, $pathCount]),

            Stat::make('التصنيفات', $categoryCount)
                ->description('تصنيفات فرعية')
                ->descriptionIcon('heroicon-m-folder')
                ->color('warning')
                ->chart([1, 3, 2, 4, 3, 5, $categoryCount]),

            Stat::make('الألعاب المنشورة', $publishedGames)
                ->description('من إجمالي '.$gameCount)
                ->descriptionIcon('heroicon-m-puzzle-piece')
                ->color('success')
                ->chart([1, 2, 2, 3, 4, 3, $publishedGames]),

            Stat::make('الأسئلة', $questionCount)
                ->description('بنك الأسئلة')
                ->descriptionIcon('heroicon-m-question-mark-circle')
                ->color('primary')
                ->chart([5, 8, 12, 10, 14, 16, $questionCount]),
        ];
    }
}
