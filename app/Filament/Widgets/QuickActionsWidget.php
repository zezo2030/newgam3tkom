<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\CategoryResource;
use App\Filament\Resources\GameResource;
use App\Filament\Resources\PathResource;
use App\Filament\Resources\QuestionResource;
use App\Filament\Resources\SeasonResource;
use App\Filament\Resources\UserResource;
use Filament\Widgets\Widget;

class QuickActionsWidget extends Widget
{
    protected static string $view = 'filament.widgets.quick-actions';

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    /** @return list<array{label: string, description: string, url: string, icon: string, color: string}> */
    public function getActions(): array
    {
        return [
            [
                'label' => 'مسار جديد',
                'description' => 'أضف مسار محتوى',
                'url' => PathResource::getUrl('create'),
                'icon' => 'heroicon-o-map',
                'color' => 'bg-sky-50 text-sky-700 ring-sky-200 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-500/30',
            ],
            [
                'label' => 'تصنيف جديد',
                'description' => 'أنشئ تصنيفاً',
                'url' => CategoryResource::getUrl('create'),
                'icon' => 'heroicon-o-folder-plus',
                'color' => 'bg-amber-50 text-amber-700 ring-amber-200 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-500/30',
            ],
            [
                'label' => 'لعبة جديدة',
                'description' => 'أضف لعبة للمنصة',
                'url' => GameResource::getUrl('create'),
                'icon' => 'heroicon-o-puzzle-piece',
                'color' => 'bg-emerald-50 text-emerald-700 ring-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-500/30',
            ],
            [
                'label' => 'سؤال جديد',
                'description' => 'وسّع بنك الأسئلة',
                'url' => QuestionResource::getUrl('create'),
                'icon' => 'heroicon-o-question-mark-circle',
                'color' => 'bg-violet-50 text-violet-700 ring-violet-200 dark:bg-violet-500/10 dark:text-violet-300 dark:ring-violet-500/30',
            ],
            [
                'label' => 'موسم جديد',
                'description' => 'فعالية موسمية',
                'url' => SeasonResource::getUrl('create'),
                'icon' => 'heroicon-o-trophy',
                'color' => 'bg-orange-50 text-orange-700 ring-orange-200 dark:bg-orange-500/10 dark:text-orange-300 dark:ring-orange-500/30',
            ],
            [
                'label' => 'المستخدمون',
                'description' => 'إدارة الحسابات',
                'url' => UserResource::getUrl('index'),
                'icon' => 'heroicon-o-users',
                'color' => 'bg-rose-50 text-rose-700 ring-rose-200 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-500/30',
            ],
        ];
    }
}
