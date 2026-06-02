<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestsResource\Pages;

class TestsResource extends GameResource
{
    protected static string $pathSlug = 'tests';

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationLabel = 'الاختبارات';

    protected static ?string $label = 'اختبار';

    protected static ?string $pluralLabel = 'الاختبارات';

    protected static ?string $navigationGroup = 'الاختبارات';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'tests-games';

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTestsGames::route('/'),
            'create' => Pages\CreateTestsGame::route('/create'),
            'edit' => Pages\EditTestsGame::route('/{record}/edit'),
        ];
    }
}
