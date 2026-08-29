<?php

namespace App\Filament\Admin\Resources\SchoolSubscriptions\Pages;

use App\Filament\Admin\Resources\SchoolSubscriptions\SchoolSubscriptionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSchoolSubscriptions extends ListRecords
{
    protected static string $resource = SchoolSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
