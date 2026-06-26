<?php

namespace App\Filament\Resources\IslamicResource\Pages;

use App\Filament\Resources\IslamicResource;
use Filament\Resources\Pages\ListRecords;

class ListIslamicGames extends ListRecords
{
    protected static string $resource = IslamicResource::class;

    // الألعاب ثابتة — لا يوجد زر إنشاء.
    protected function getHeaderActions(): array
    {
        return [];
    }
}
