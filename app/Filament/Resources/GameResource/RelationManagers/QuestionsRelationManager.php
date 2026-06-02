<?php

namespace App\Filament\Resources\GameResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    protected static ?string $title = 'أسئلة اللعبة';

    protected static ?string $modelLabel = 'سؤال';

    protected static ?string $pluralModelLabel = 'أسئلة اللعبة';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Textarea::make('text')
                ->label('نص السؤال')
                ->required()
                ->rows(3)
                ->columnSpanFull(),

            Forms\Components\Repeater::make('options')
                ->simple(Forms\Components\TextInput::make('value')->required())
                ->label('الخيارات')
                ->addActionLabel('إضافة خيار')
                ->minItems(2)
                ->defaultItems(4)
                ->columnSpanFull(),

            Forms\Components\TextInput::make('correct_index')
                ->label('رقم الإجابة الصحيحة')
                ->numeric()
                ->minValue(0)
                ->required()
                ->helperText('0 = الخيار الأول، 1 = الثاني، وهكذا'),

            Forms\Components\TextInput::make('points')
                ->label('النقاط')
                ->numeric()
                ->minValue(0)
                ->default(0),

            Forms\Components\TextInput::make('time_limit')
                ->label('الوقت المسموح (ثانية)')
                ->numeric()
                ->minValue(1)
                ->placeholder('اتركه فارغًا لعدم التقييد'),

            Forms\Components\TextInput::make('sort_order')
                ->label('ترتيب العرض')
                ->numeric()
                ->default(0),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('text')
            ->columns([
                Tables\Columns\TextColumn::make('text')
                    ->label('السؤال')
                    ->limit(70)
                    ->searchable(),
                Tables\Columns\TextColumn::make('correct_index')
                    ->label('الإجابة الصحيحة'),
                Tables\Columns\TextColumn::make('points')
                    ->label('النقاط')
                    ->sortable(),
                Tables\Columns\TextColumn::make('time_limit')
                    ->label('الوقت (ث)')
                    ->placeholder('بدون وقت'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('الترتيب')
                    ->sortable(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('إضافة سؤال'),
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
}
