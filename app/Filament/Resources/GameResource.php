<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GameResource\Pages;
use App\Filament\Resources\GameResource\RelationManagers;
use App\Models\Game;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class GameResource extends Resource
{
    protected static ?string $model = Game::class;

    protected static string $pathSlug = 'games';

    protected static ?string $navigationIcon = 'heroicon-o-puzzle-piece';

    protected static ?string $navigationLabel = 'الألعاب';

    protected static ?string $label = 'لعبة';

    protected static ?string $pluralLabel = 'الألعاب';

    protected static ?string $navigationGroup = 'الألعاب';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('category_id')
                ->label('التصنيف')
                ->relationship(
                    'category',
                    'name',
                    modifyQueryUsing: fn (Builder $query) => $query->whereHas(
                        'path',
                        fn (Builder $query) => $query->where('slug', static::$pathSlug),
                    ),
                )
                ->searchable()
                ->preload()
                ->required(),

            Forms\Components\TextInput::make('title')
                ->label('العنوان')
                ->required()
                ->maxLength(200),

            Forms\Components\TextInput::make('icon')
                ->label('الأيقونة')
                ->maxLength(16),

            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('points')
                    ->label('النقاط')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),

                Forms\Components\Select::make('type')
                    ->label('طريقة اللعب')
                    ->options(Game::typeOptions())
                    ->helperText('اختر الطريقة المناسبة لكل لعبة أو تحدي: اختيار سريع، وقت، مواجهة، أو بطولة.')
                    ->required(),
            ]),

            Forms\Components\Grid::make(2)->schema([
                Forms\Components\Toggle::make('is_published')
                    ->label('منشور')
                    ->default(true),

                Forms\Components\TextInput::make('sort_order')
                    ->label('ترتيب العرض')
                    ->numeric()
                    ->default(0),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('icon')->label(''),
                Tables\Columns\TextColumn::make('title')->label('العنوان')->searchable()->limit(40),
                Tables\Columns\TextColumn::make('category.path.label')->label('المسار')->sortable(),
                Tables\Columns\TextColumn::make('category.name')->label('التصنيف')->sortable(),
                Tables\Columns\TextColumn::make('type_label')->label('طريقة اللعب')->badge(),
                Tables\Columns\TextColumn::make('points')->label('النقاط')->sortable(),
                Tables\Columns\IconColumn::make('is_published')->label('منشور')->boolean(),
                Tables\Columns\TextColumn::make('questions_count')
                    ->label('الأسئلة')
                    ->counts('questions'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('طريقة اللعب')
                    ->options(Game::typeOptions()),
                Tables\Filters\TernaryFilter::make('is_published')->label('منشور'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()->requiresConfirmation(),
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
            RelationManagers\QuestionsRelationManager::class,
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('category.path', fn (Builder $query) => $query->where('slug', static::$pathSlug));
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGames::route('/'),
            'create' => Pages\CreateGame::route('/create'),
            'edit' => Pages\EditGame::route('/{record}/edit'),
        ];
    }
}
