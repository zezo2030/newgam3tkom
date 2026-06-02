<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuestionResource\Pages;
use App\Models\Question;
use Filament\Forms;
use Filament\Forms\Form;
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
                ->required(),

            Forms\Components\Textarea::make('text')
                ->label('نص السؤال')
                ->required()
                ->rows(3),

            Forms\Components\Repeater::make('options')
                ->simple(Forms\Components\TextInput::make('value')->required())
                ->label('الخيارات')
                ->addActionLabel('إضافة خيار')
                ->minItems(2)
                ->defaultItems(4),

            Forms\Components\TextInput::make('correct_index')
                ->label('رقم الإجابة الصحيحة (يبدأ من 0)')
                ->numeric()
                ->minValue(0)
                ->required()
                ->helperText('0 = الخيار الأول، 1 = الثاني، إلخ'),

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
            ->whereHas('game.category.path', fn (Builder $query) => $query->where('slug', static::$pathSlug));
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
