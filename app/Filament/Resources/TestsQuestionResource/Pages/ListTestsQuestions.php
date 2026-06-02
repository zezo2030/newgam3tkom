<?php

namespace App\Filament\Resources\TestsQuestionResource\Pages;

use App\Filament\Resources\TestsQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTestsQuestions extends ListRecords
{
    protected static string $resource = TestsQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
