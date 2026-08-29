<?php

namespace App\Filament\School\Resources\PaymentServices\Pages;

use App\Filament\School\Resources\PaymentServices\PaymentServiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPaymentServices extends ListRecords
{
    protected static string $resource = PaymentServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
