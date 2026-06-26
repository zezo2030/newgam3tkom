<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GameResource\Pages;
use App\Filament\Resources\GameResource\RelationManagers;
use App\Models\Game;
use App\Support\NumberOrderingQuestion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class GameResource extends Resource
{
    protected static ?string $model = Game::class;

    /**
     * الألعاب ثابتة: لكل لعبة تصميم (style) خاص بها، لذا يُمنع إنشاء ألعاب جديدة
     * أو حذف القائمة الحالية. يُسمح فقط بالتعديل والتفعيل/التعطيل.
     */
    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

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
            // هوية اللعبة: ثابتة لأن لكل لعبة سلوب وتصميم خاص بها مرتبط بعنوانها.
            // تُعرض للقراءة فقط حتى لا يؤدي تعديلها إلى كسر سلوب اللعبة.
            Forms\Components\Section::make('هوية اللعبة')
                ->description('سلوب اللعبة وتصميمها ثابتان ومرتبطان بهذه البيانات — للعرض فقط ولا يمكن تعديلها.')
                ->icon('heroicon-o-lock-closed')
                ->columns(2)
                ->schema([
                    Forms\Components\Placeholder::make('title_display')
                        ->label('العنوان')
                        ->content(fn (?Game $record): string => $record?->title ?? '—'),

                    Forms\Components\Placeholder::make('play_style')
                        ->label('نمط اللعب')
                        ->content(fn (?Game $record): string => static::playStyleLabel($record)),

                    Forms\Components\Placeholder::make('category_display')
                        ->label('التصنيف')
                        ->content(fn (?Game $record): string => $record?->category?->name ?? '—'),

                    Forms\Components\Placeholder::make('path_display')
                        ->label('المسار')
                        ->content(fn (?Game $record): string => $record?->category?->path?->label ?? '—'),
                ]),

            // الإعدادات القابلة للتعديل: قيم تشغيلية آمنة + التفعيل/التعطيل.
            Forms\Components\Section::make('الإعدادات')
                ->description('يمكنك ضبط هذه القيم أو تفعيل/تعطيل اللعبة.')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('icon')
                        ->label('الأيقونة')
                        ->maxLength(16),

                    Forms\Components\TextInput::make('points')
                        ->label('النقاط')
                        ->numeric()
                        ->minValue(0)
                        ->default(0)
                        ->required(),

                    Forms\Components\Toggle::make('is_published')
                        ->label('مُفعّلة')
                        ->helperText('عند الإيقاف تختفي اللعبة تماماً من الموقع.')
                        ->default(true),

                    Forms\Components\TextInput::make('sort_order')
                        ->label('ترتيب العرض')
                        ->numeric()
                        ->default(0),
                ]),
        ]);
    }

    /** Human-readable label for the game's actual play mechanic (driven by its title, not the `type` enum). */
    protected static function playStyleLabel(?Game $record): string
    {
        if ($record && NumberOrderingQuestion::isGameTitle($record->title)) {
            return 'ترتيب الأرقام — لعبة تفاعلية (سحب وترتيب الأرقام تصاعديًا)';
        }

        return $record?->type_label ?? '—';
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
                Tables\Columns\ToggleColumn::make('is_published')
                    ->label('مُفعّلة')
                    ->onColor('success')
                    ->offColor('danger'),
                Tables\Columns\TextColumn::make('questions_count')
                    ->label('الأسئلة')
                    ->counts('questions'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('طريقة اللعب')
                    ->options(Game::typeOptions()),
                Tables\Filters\TernaryFilter::make('is_published')->label('مُفعّلة'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('publish')
                        ->label('تفعيل')
                        ->icon('heroicon-o-eye')
                        ->color('success')
                        ->action(fn (Collection $records) => $records->each->update(['is_published' => true]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('unpublish')
                        ->label('تعطيل')
                        ->icon('heroicon-o-eye-slash')
                        ->color('danger')
                        ->action(fn (Collection $records) => $records->each->update(['is_published' => false]))
                        ->deselectRecordsAfterCompletion(),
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
            ->with('category.path')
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
