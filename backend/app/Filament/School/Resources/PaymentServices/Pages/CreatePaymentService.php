<?php

namespace App\Filament\School\Resources\PaymentServices\Pages;

use App\Filament\School\Resources\PaymentServices\PaymentServiceResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePaymentService extends CreateRecord
{
    protected static string $resource = PaymentServiceResource::class;
}
