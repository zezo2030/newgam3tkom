<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuestionResource\Pages;
use App\Models\Game;
use App\Models\Question;
use App\Support\NumberOrderingQuestion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class QuestionResource extends Resource
{
    protected static ?string $model = Question::class;

    protected static string $pathSlug = 'games';

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationLabel = 'الأسئلة';

    protected static ?string $label = 'سؤال';

    protected static ?string $pluralLabel = 'الأسئلة';

    protected static ?string $navigationGroup = 'الألعاب';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('game_id')
                ->label('اللعبة')
                ->relationship(
                    'game',
                    'title',
                    modifyQueryUsing: fn (Builder $query) => $query->whereHas(
                        'category.path',
                        fn (Builder $query) => $query->where('slug', static::$pathSlug),
                    ),
                )
                ->searchable()
                ->preload()
                ->live()
                ->required(),

            Forms\Components\Section::make('جولة ترتيب الأرقام')
                ->description('أدخل الأرقام بالترتيب الذي سيظهر للاعب. سيتم إنشاء الترتيب الصحيح والاختيارات تلقائيًا.')
                ->schema([
                    Forms\Components\Repeater::make('ordering_numbers')
                        ->simple(
                            Forms\Components\TextInput::make('value')
                                ->label('رقم')
                                ->numeric()
                                ->required(),
                        )
                        ->label('الأرقام المعروضة للاعب')
                        ->addActionLabel('إضافة رقم')
                        ->minItems(2)
                        ->defaultItems(4)
                        ->afterStateHydrated(function (Forms\Components\Repeater $component, ?Question $record): void {
                            if (! $record || ! NumberOrderingQuestion::isGameTitle($record->game?->title)) {
                                return;
                            }

                            $component->state(NumberOrderingQuestion::numbersFromText($record->text));
                        }),
                ])
                ->visible(fn (Get $get): bool => static::isNumberOrderingGameId($get('game_id')))
                ->columnSpanFull(),

            Forms\Components\Textarea::make('text')
                ->label('نص السؤال')
                ->required(fn (Get $get): bool => ! static::isNumberOrderingGameId($get('game_id')))
                ->rows(3)
                ->visible(fn (Get $get): bool => ! static::isNumberOrderingGameId($get('game_id'))),

            Forms\Components\Repeater::make('options')
                ->simple(Forms\Components\TextInput::make('value')->required())
                ->label('الخيارات')
                ->addActionLabel('إضافة خيار')
                ->minItems(2)
                ->defaultItems(4)
                ->visible(fn (Get $get): bool => ! static::isNumberOrderingGameId($get('game_id'))),

            Forms\Components\TextInput::make('correct_index')
                ->label('رقم الإجابة الصحيحة (يبدأ من 0)')
                ->numeric()
                ->minValue(0)
                ->required(fn (Get $get): bool => ! static::isNumberOrderingGameId($get('game_id')))
                ->helperText('0 = الخيار الأول، 1 = الثاني، إلخ')
                ->visible(fn (Get $get): bool => ! static::isNumberOrderingGameId($get('game_id'))),

            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('points')
                    ->label('النقاط')
                    ->numeric()
                    ->minValue(0)
                    ->default(0),

                Forms\Components\TextInput::make('time_limit')
                    ->label('الوقت المسموح (ثانية)')
                    ->numeric()
                    ->minValue(1)
                    ->placeholder('اتركه فارغاً لعدم التقييد'),
            ]),

            Forms\Components\TextInput::make('sort_order')
                ->label('ترتيب العرض')
                ->numeric()
                ->default(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('text')->label('السؤال')->limit(60)->searchable(),
                Tables\Columns\TextColumn::make('game.category.path.label')->label('المسار')->sortable(),
                Tables\Columns\TextColumn::make('game.category.name')->label('التصنيف')->limit(28)->sortable(),
                Tables\Columns\TextColumn::make('game.title')->label('اللعبة')->limit(30)->sortable(),
                Tables\Columns\TextColumn::make('correct_index')->label('الإجابة الصحيحة'),
                Tables\Columns\TextColumn::make('points')->label('النقاط')->sortable(),
                Tables\Columns\TextColumn::make('time_limit')->label('الوقت (ث)'),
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
        return [];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('game.category.path')
            ->whereHas('game.category.path', fn (Builder $query) => $query->where('slug', static::$pathSlug));
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function prepareFormData(array $data): array
    {
        if (! static::isNumberOrderingGameId($data['game_id'] ?? null)) {
            unset($data['ordering_numbers']);

            return $data;
        }

        $payload = NumberOrderingQuestion::payload($data['ordering_numbers'] ?? []);

        unset($data['ordering_numbers']);

        return array_merge($data, $payload);
    }

    public static function isNumberOrderingGameId(mixed $gameId): bool
    {
        if (! $gameId) {
            return false;
        }

        return NumberOrderingQuestion::isGameTitle(
            Game::query()->whereKey($gameId)->value('title'),
        );
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuestions::route('/'),
            'create' => Pages\CreateQuestion::route('/create'),
            'edit' => Pages\EditQuestion::route('/{record}/edit'),
        ];
    }
}
