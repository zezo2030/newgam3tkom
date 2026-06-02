<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'المستخدمون';

    protected static ?string $label = 'مستخدم';

    protected static ?string $pluralLabel = 'المستخدمون';

    protected static ?string $navigationGroup = 'المستخدمون والمواسم';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('الاسم')
                ->required()
                ->maxLength(120)
                ->disabled(),

            Forms\Components\TextInput::make('email')
                ->label('البريد الإلكتروني')
                ->email()
                ->required()
                ->maxLength(180)
                ->disabled(),

            Forms\Components\Select::make('role')
                ->label('الدور')
                ->options([
                    'player' => 'لاعب',
                    'admin' => 'مشرف',
                ])
                ->required(),

            Forms\Components\Toggle::make('is_enabled')
                ->label('الحساب مفعَّل')
                ->default(true),

            Forms\Components\TextInput::make('total_points')
                ->label('إجمالي النقاط')
                ->numeric()
                ->disabled(),

            Forms\Components\TextInput::make('current_streak')
                ->label('السلسلة الحالية (أيام)')
                ->numeric()
                ->disabled(),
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

                Tables\Columns\TextColumn::make('email')
                    ->label('البريد الإلكتروني')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('role')
                    ->label('الدور')
                    ->colors([
                        'warning' => 'player',
                        'success' => 'admin',
                    ])
                    ->formatStateUsing(fn (string $state) => $state === 'admin' ? 'مشرف' : 'لاعب'),

                Tables\Columns\IconColumn::make('is_enabled')
                    ->label('مفعَّل')
                    ->boolean(),

                Tables\Columns\TextColumn::make('total_points')
                    ->label('النقاط')
                    ->sortable()
                    ->numeric(),

                Tables\Columns\TextColumn::make('current_streak')
                    ->label('السلسلة')
                    ->sortable()
                    ->numeric(),

                Tables\Columns\TextColumn::make('progress_count')
                    ->label('الألعاب المكتملة')
                    ->counts('progress')
                    ->sortable(),
            ])
            ->defaultSort('total_points', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->label('الدور')
                    ->options([
                        'player' => 'لاعب',
                        'admin' => 'مشرف',
                    ]),

                Tables\Filters\TernaryFilter::make('is_enabled')
                    ->label('الحالة')
                    ->trueLabel('مفعَّل')
                    ->falseLabel('معطَّل'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل'),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
