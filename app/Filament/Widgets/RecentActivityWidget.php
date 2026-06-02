<?php

namespace App\Filament\Widgets;

use App\Models\Activity;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentActivityWidget extends BaseWidget
{
    protected static ?string $heading = 'النشاط الأخير';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(Activity::query()->with('user')->latest())
            ->defaultPaginationPageOption(8)
            ->emptyStateHeading('لا يوجد نشاط بعد')
            ->emptyStateDescription('سيظهر هنا نشاط اللاعبين فور بدء اللعب.')
            ->emptyStateIcon('heroicon-o-bolt')
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('المستخدم')
                    ->searchable()
                    ->weight('bold')
                    ->icon('heroicon-m-user'),

                Tables\Columns\TextColumn::make('type')
                    ->label('النوع')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'game_completed' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'game_completed' => 'إكمال لعبة',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('ref_label')
                    ->label('العنوان')
                    ->limit(40)
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('الوقت')
                    ->since()
                    ->sortable()
                    ->color('gray'),
            ]);
    }
}
