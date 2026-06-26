<?php

namespace App\Filament\Resources\TestsResource\Pages;

use App\Filament\Resources\TestsResource;
use Filament\Resources\Pages\EditRecord;

class EditTestsGame extends EditRecord
{
    protected static string $resource = TestsResource::class;

    // الألعاب ثابتة — لا يمكن حذفها.
    protected function getHeaderActions(): array
    {
        return [];
    }
}
