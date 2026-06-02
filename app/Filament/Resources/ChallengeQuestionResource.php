<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChallengeQuestionResource\Pages;

class ChallengeQuestionResource extends QuestionResource
{
    protected static string $pathSlug = 'challenges';

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationLabel = 'الأسئلة';

    protected static ?string $label = 'سؤال تحدي';

    protected static ?string $pluralLabel = 'أسئلة التحديات';

    protected static ?string $navigationGroup = 'التحديات';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'challenge-questions';

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListChallengeQuestions::route('/'),
            'create' => Pages\CreateChallengeQuestion::route('/create'),
            'edit' => Pages\EditChallengeQuestion::route('/{record}/edit'),
        ];
    }
}
