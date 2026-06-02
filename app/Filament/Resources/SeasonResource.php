<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SeasonResource\Pages;
use App\Models\Season;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SeasonResource extends Resource
{
    protected static ?string $model = Season::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $navigationLabel = 'المواسم';

    protected static ?string $label = 'موسم';

    protected static ?string $pluralLabel = 'المواسم';

    protected static ?string $navigationGroup = 'المستخدمون والمواسم';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('اسم الموسم')
                ->required()
                ->maxLength(150),

            Forms\Components\Select::make('status')
                ->label('الحالة')
                ->options([
                    'upcoming' => 'قادم',
                    'active' => 'نشط',
                    'ended' => 'منتهي',
                ])
                ->default('upcoming')
                ->required(),

            Forms\Components\Grid::make(2)->schema([
                Forms\Components\DatePicker::make('starts_at')
                    ->label('تاريخ البداية')
                    ->required()
                    ->afterOrEqual('today'),

                Forms\Components\DatePicker::make('ends_at')
                    ->label('تاريخ النهاية')
                    ->required()
                    ->afterOrEqual('starts_at'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('الحالة')
                    ->colors([
                        'secondary' => 'upcoming',
                        'success' => 'active',
                        'danger' => 'ended',
                    ])
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'upcoming' => 'قادم',
                        'active' => 'نشط',
                        'ended' => 'منتهي',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('starts_at')
                    ->label('البداية')
                    ->date('Y-m-d')
                    ->sortable(),

                Tables\Columns\TextColumn::make('ends_at')
                    ->label('النهاية')
                    ->date('Y-m-d')
                    ->sortable(),
            ])
            ->defaultSort('starts_at', 'desc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('حذف الموسم')
                    ->modalSubmitActionLabel('نعم، احذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSeasons::route('/'),
            'create' => Pages\CreateSeason::route('/create'),
            'edit' => Pages\EditSeason::route('/{record}/edit'),
        ];
    }
}
