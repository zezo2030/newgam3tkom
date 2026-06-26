<?php

namespace App\Filament\Resources\GameResource\RelationManagers;

use App\Models\Question;
use App\Support\NumberOrderingQuestion;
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
                            if (! $record) {
                                return;
                            }

                            $component->state(NumberOrderingQuestion::numbersFromText($record->text));
                        }),
                ])
                ->visible(fn (): bool => $this->isNumberOrderingGame())
                ->columnSpanFull(),

            Forms\Components\Textarea::make('text')
                ->label('نص السؤال')
                ->required(fn (): bool => ! $this->isNumberOrderingGame())
                ->rows(3)
                ->visible(fn (): bool => ! $this->isNumberOrderingGame())
                ->columnSpanFull(),

            Forms\Components\Repeater::make('options')
                ->simple(Forms\Components\TextInput::make('value')->required())
                ->label('الخيارات')
                ->addActionLabel('إضافة خيار')
                ->minItems(2)
                ->defaultItems(4)
                ->visible(fn (): bool => ! $this->isNumberOrderingGame())
                ->columnSpanFull(),

            Forms\Components\TextInput::make('correct_index')
                ->label('رقم الإجابة الصحيحة')
                ->numeric()
                ->minValue(0)
                ->required(fn (): bool => ! $this->isNumberOrderingGame())
                ->helperText('0 = الخيار الأول، 1 = الثاني، وهكذا')
                ->visible(fn (): bool => ! $this->isNumberOrderingGame()),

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
                    ->label('إضافة سؤال')
                    ->mutateFormDataUsing(fn (array $data): array => $this->prepareFormData($data)),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->mutateFormDataUsing(fn (array $data): array => $this->prepareFormData($data)),
                Tables\Actions\DeleteAction::make()->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function prepareFormData(array $data): array
    {
        if (! $this->isNumberOrderingGame()) {
            unset($data['ordering_numbers']);

            return $data;
        }

        $payload = NumberOrderingQuestion::payload($data['ordering_numbers'] ?? []);

        unset($data['ordering_numbers']);

        return array_merge($data, $payload);
    }

    private function isNumberOrderingGame(): bool
    {
        return NumberOrderingQuestion::isGameTitle($this->getOwnerRecord()->title);
    }
}
