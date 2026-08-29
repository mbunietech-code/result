<?php

namespace App\Filament\School\Resources\GradingSchemes\Pages;

use App\Filament\School\Resources\GradingSchemes\GradingSchemeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGradingScheme extends EditRecord
{
    protected static string $resource = GradingSchemeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
