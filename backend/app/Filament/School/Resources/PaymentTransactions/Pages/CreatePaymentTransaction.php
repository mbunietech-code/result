<?php

namespace App\Filament\School\Resources\PaymentTransactions\Pages;

use App\Filament\School\Resources\PaymentTransactions\PaymentTransactionResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePaymentTransaction extends CreateRecord
{
    protected static string $resource = PaymentTransactionResource::class;
}
