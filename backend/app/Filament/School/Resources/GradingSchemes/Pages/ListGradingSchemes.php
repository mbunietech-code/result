<?php

namespace App\Filament\School\Resources\GradingSchemes\Pages;

use App\Filament\School\Resources\GradingSchemes\GradingSchemeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGradingSchemes extends ListRecords
{
    protected static string $resource = GradingSchemeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
