<?php

namespace App\Filament\Resources\ScienceQuestionResource\Pages;

use App\Filament\Resources\ScienceQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditScienceQuestion extends EditRecord
{
    protected static string $resource = ScienceQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
