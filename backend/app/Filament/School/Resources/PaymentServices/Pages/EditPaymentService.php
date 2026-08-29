<?php

namespace App\Filament\School\Resources\PaymentServices\Pages;

use App\Filament\School\Resources\PaymentServices\PaymentServiceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPaymentService extends EditRecord
{
    protected static string $resource = PaymentServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
