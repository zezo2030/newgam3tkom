<?php

namespace App\Filament\Resources\ScienceResource\Pages;

use App\Filament\Resources\ScienceResource;
use Filament\Resources\Pages\EditRecord;

class EditScienceGame extends EditRecord
{
    protected static string $resource = ScienceResource::class;

    // الألعاب ثابتة — لا يمكن حذفها.
    protected function getHeaderActions(): array
    {
        return [];
    }
}
