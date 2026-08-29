<?php

namespace App\Filament\School\Resources\SmsMessages\Pages;

use App\Filament\School\Resources\SmsMessages\SmsMessageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSmsMessage extends EditRecord
{
    protected static string $resource = SmsMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
