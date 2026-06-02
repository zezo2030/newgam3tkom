<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ScienceQuestionResource\Pages;

class ScienceQuestionResource extends QuestionResource
{
    protected static string $pathSlug = 'science';

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationLabel = 'أسئلة العلوم والتقنية';

    protected static ?string $label = 'سؤال علوم وتقنية';

    protected static ?string $pluralLabel = 'أسئلة العلوم والتقنية';

    protected static ?string $navigationGroup = 'العلوم والتقنية';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'science-questions';

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListScienceQuestions::route('/'),
            'create' => Pages\CreateScienceQuestion::route('/create'),
            'edit' => Pages\EditScienceQuestion::route('/{record}/edit'),
        ];
    }
}
