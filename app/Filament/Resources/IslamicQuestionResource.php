<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IslamicQuestionResource\Pages;

class IslamicQuestionResource extends QuestionResource
{
    protected static string $pathSlug = 'islamic';

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationLabel = 'أسئلة الإسلاميات';

    protected static ?string $label = 'سؤال إسلامي';

    protected static ?string $pluralLabel = 'أسئلة الإسلاميات';

    protected static ?string $navigationGroup = 'إسلاميات';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'islamic-questions';

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIslamicQuestions::route('/'),
            'create' => Pages\CreateIslamicQuestion::route('/create'),
            'edit' => Pages\EditIslamicQuestion::route('/{record}/edit'),
        ];
    }
}
