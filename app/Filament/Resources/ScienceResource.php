<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ScienceResource\Pages;

class ScienceResource extends GameResource
{
    protected static string $pathSlug = 'science';

    protected static ?string $navigationIcon = 'heroicon-o-beaker';

    protected static ?string $navigationLabel = 'العلوم والتقنية';

    protected static ?string $label = 'لعبة علوم وتقنية';

    protected static ?string $pluralLabel = 'العلوم والتقنية';

    protected static ?string $navigationGroup = 'العلوم والتقنية';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'science-games';

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListScienceGames::route('/'),
            'create' => Pages\CreateScienceGame::route('/create'),
            'edit' => Pages\EditScienceGame::route('/{record}/edit'),
        ];
    }
}
