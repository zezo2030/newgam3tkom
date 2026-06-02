<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChallengeResource\Pages;

class ChallengeResource extends GameResource
{
    protected static string $pathSlug = 'challenges';

    protected static ?string $navigationIcon = 'heroicon-o-bolt';

    protected static ?string $navigationLabel = 'التحديات';

    protected static ?string $label = 'تحدي';

    protected static ?string $pluralLabel = 'التحديات';

    protected static ?string $navigationGroup = 'التحديات';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'challenges';

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListChallenges::route('/'),
            'create' => Pages\CreateChallenge::route('/create'),
            'edit' => Pages\EditChallenge::route('/{record}/edit'),
        ];
    }
}
