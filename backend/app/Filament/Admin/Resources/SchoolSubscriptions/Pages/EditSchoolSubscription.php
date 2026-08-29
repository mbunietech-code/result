<?php

namespace App\Filament\Admin\Resources\SchoolSubscriptions\Pages;

use App\Filament\Admin\Resources\SchoolSubscriptions\SchoolSubscriptionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSchoolSubscription extends EditRecord
{
    protected static string $resource = SchoolSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
