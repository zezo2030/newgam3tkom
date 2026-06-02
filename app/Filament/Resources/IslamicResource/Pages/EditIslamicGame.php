<?php

namespace App\Filament\Resources\IslamicResource\Pages;

use App\Filament\Resources\IslamicResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIslamicGame extends EditRecord
{
    protected static string $resource = IslamicResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
