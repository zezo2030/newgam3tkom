<?php

namespace App\Filament\Resources\IslamicResource\Pages;

use App\Filament\Resources\IslamicResource;
use Filament\Resources\Pages\EditRecord;

class EditIslamicGame extends EditRecord
{
    protected static string $resource = IslamicResource::class;

    // الألعاب ثابتة — لا يمكن حذفها.
    protected function getHeaderActions(): array
    {
        return [];
    }
}
