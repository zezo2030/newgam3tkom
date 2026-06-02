<?php

namespace App\Filament\Resources\ChallengeQuestionResource\Pages;

use App\Filament\Resources\ChallengeQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListChallengeQuestions extends ListRecords
{
    protected static string $resource = ChallengeQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
