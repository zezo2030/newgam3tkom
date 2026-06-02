<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IslamicResource\Pages;

class IslamicResource extends GameResource
{
    protected static string $pathSlug = 'islamic';

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'الإسلاميات';

    protected static ?string $label = 'لعبة إسلامية';

    protected static ?string $pluralLabel = 'الإسلاميات';

    protected static ?string $navigationGroup = 'إسلاميات';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'islamic-games';

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIslamicGames::route('/'),
            'create' => Pages\CreateIslamicGame::route('/create'),
            'edit' => Pages\EditIslamicGame::route('/{record}/edit'),
        ];
    }
}
