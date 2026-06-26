<?php

namespace App\Filament\Resources\ScienceResource\Pages;

use App\Filament\Resources\ScienceResource;
use Filament\Resources\Pages\ListRecords;

class ListScienceGames extends ListRecords
{
    protected static string $resource = ScienceResource::class;

    // الألعاب ثابتة — لا يوجد زر إنشاء.
    protected function getHeaderActions(): array
    {
        return [];
    }
}
