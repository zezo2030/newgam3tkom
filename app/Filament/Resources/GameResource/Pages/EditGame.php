<?php

namespace App\Filament\Resources\GameResource\Pages;

use App\Filament\Resources\GameResource;
use Filament\Resources\Pages\EditRecord;

class EditGame extends EditRecord
{
    protected static string $resource = GameResource::class;

    // الألعاب ثابتة — لا يمكن حذفها.
    protected function getHeaderActions(): array
    {
        return [];
    }
}
