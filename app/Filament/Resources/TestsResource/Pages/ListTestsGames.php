<?php

namespace App\Filament\Resources\TestsResource\Pages;

use App\Filament\Resources\TestsResource;
use Filament\Resources\Pages\ListRecords;

class ListTestsGames extends ListRecords
{
    protected static string $resource = TestsResource::class;

    // الألعاب ثابتة — لا يوجد زر إنشاء.
    protected function getHeaderActions(): array
    {
        return [];
    }
}
