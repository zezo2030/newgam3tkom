<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestsQuestionResource\Pages;

class TestsQuestionResource extends QuestionResource
{
    protected static string $pathSlug = 'tests';

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationLabel = 'أسئلة الاختبارات';

    protected static ?string $label = 'سؤال اختبار';

    protected static ?string $pluralLabel = 'أسئلة الاختبارات';

    protected static ?string $navigationGroup = 'الاختبارات';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'tests-questions';

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTestsQuestions::route('/'),
            'create' => Pages\CreateTestsQuestion::route('/create'),
            'edit' => Pages\EditTestsQuestion::route('/{record}/edit'),
        ];
    }
}
