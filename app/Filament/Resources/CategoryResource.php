<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationLabel = 'التصنيفات';

    protected static ?string $label = 'تصنيف';

    protected static ?string $pluralLabel = 'التصنيفات';

    protected static ?string $navigationGroup = 'إدارة المحتوى';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('path_id')
                ->label('المسار')
                ->relationship('path', 'label')
                ->searchable()
                ->preload()
                ->required(),

            Forms\Components\TextInput::make('name')
                ->label('الاسم')
                ->required()
                ->maxLength(150),

            Forms\Components\TextInput::make('icon')
                ->label('الأيقونة')
                ->maxLength(16),

            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('color_from')
                    ->label('لون البداية')
                    ->placeholder('#RRGGBB'),
                Forms\Components\TextInput::make('color_to')
                    ->label('لون النهاية')
                    ->placeholder('#RRGGBB'),
            ]),

            Forms\Components\TextInput::make('badge')
                ->label('الشارة')
                ->maxLength(60),

            Forms\Components\TextInput::make('players_label')
                ->label('تسمية المشاركين')
                ->maxLength(60),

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
                Tables\Columns\TextColumn::make('icon')->label(''),
                Tables\Columns\TextColumn::make('name')->label('الاسم')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('path.label')->label('المسار')->sortable(),
                Tables\Columns\TextColumn::make('games_count')
                    ->label('الألعاب')
                    ->counts('games')
                    ->sortable(),
                Tables\Columns\TextColumn::make('sort_order')->label('الترتيب')->sortable(),
            ])
            ->defaultSort('sort_order')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('حذف التصنيف')
                    ->modalDescription(fn (Category $record): string => sprintf(
                        'سيتم حذف هذا التصنيف و%d لعبة وجميع أسئلتها. هل تريد المتابعة؟',
                        $record->games()->count(),
                    ))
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}
