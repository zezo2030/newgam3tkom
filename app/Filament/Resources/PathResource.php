<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PathResource\Pages;
use App\Models\Path;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PathResource extends Resource
{
    protected static ?string $model = Path::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';

    protected static ?string $navigationLabel = 'المسارات';

    protected static ?string $label = 'مسار';

    protected static ?string $pluralLabel = 'المسارات';

    protected static ?string $navigationGroup = 'إدارة المحتوى';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\TextInput::make('slug')
                    ->label('المعرّف (slug)')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(80)
                    ->helperText('حروف صغيرة وشرطات فقط — يُستخدم في الروابط'),

                Forms\Components\TextInput::make('label')
                    ->label('الاسم')
                    ->required()
                    ->maxLength(120),

                Forms\Components\TextInput::make('emoji')
                    ->label('الإيموجي')
                    ->maxLength(16),

                Forms\Components\TextInput::make('title')
                    ->label('العنوان الرئيسي')
                    ->maxLength(200),

                Forms\Components\Textarea::make('intro')
                    ->label('المقدمة')
                    ->rows(3),

                Forms\Components\Grid::make(3)->schema([
                    Forms\Components\TextInput::make('brand_color_a')
                        ->label('اللون أ')
                        ->placeholder('#RRGGBB'),
                    Forms\Components\TextInput::make('brand_color_b')
                        ->label('اللون ب')
                        ->placeholder('#RRGGBB'),
                    Forms\Components\TextInput::make('brand_color_c')
                        ->label('اللون ج')
                        ->placeholder('#RRGGBB'),
                ]),

                Forms\Components\TextInput::make('sort_order')
                    ->label('ترتيب العرض')
                    ->numeric()
                    ->default(0),
            ]),

            Forms\Components\Section::make('الأقسام الشائعة')->schema([
                Forms\Components\Repeater::make('popular')
                    ->simple(Forms\Components\TextInput::make('value')->required())
                    ->label('العناصر الشائعة')
                    ->addActionLabel('إضافة عنصر')
                    ->defaultItems(0),
            ]),

            Forms\Components\Section::make('خطوات المشاركة')->schema([
                Forms\Components\Repeater::make('steps')
                    ->simple(Forms\Components\TextInput::make('value')->required())
                    ->label('الخطوات')
                    ->addActionLabel('إضافة خطوة')
                    ->defaultItems(0),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('emoji')->label(''),
                Tables\Columns\TextColumn::make('label')->label('الاسم')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('slug')->label('المعرّف')->searchable(),
                Tables\Columns\TextColumn::make('categories_count')
                    ->label('التصنيفات')
                    ->counts('categories')
                    ->sortable(),
                Tables\Columns\TextColumn::make('sort_order')->label('الترتيب')->sortable(),
            ])
            ->defaultSort('sort_order')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('حذف المسار')
                    ->modalDescription(fn (Path $record): string => sprintf(
                        'سيتم حذف هذا المسار و%d تصنيف وجميع ألعابها. هل تريد المتابعة؟',
                        $record->categories()->count(),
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
            'index' => Pages\ListPaths::route('/'),
            'create' => Pages\CreatePath::route('/create'),
            'edit' => Pages\EditPath::route('/{record}/edit'),
        ];
    }
}
