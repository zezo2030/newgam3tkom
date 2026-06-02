<?php

namespace App\Filament\Resources\TestsQuestionResource\Pages;

use App\Filament\Resources\TestsQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTestsQuestion extends EditRecord
{
    protected static string $resource = TestsQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
