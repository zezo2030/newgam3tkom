<?php

namespace App\Filament\Resources\IslamicQuestionResource\Pages;

use App\Filament\Resources\IslamicQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIslamicQuestions extends ListRecords
{
    protected static string $resource = IslamicQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
