<?php

namespace App\Filament\School\Resources\PaymentTransactions\Schemas;

use App\Enums\PaymentStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PaymentTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('public_id')
                    ->required(),
                Select::make('school_id')
                    ->relationship('school', 'name')
                    ->required(),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('student_id')
                    ->relationship('student', 'id'),
                Select::make('examination_id')
                    ->relationship('examination', 'name'),
                TextInput::make('payment_service_id')
                    ->required()
                    ->numeric(),
                TextInput::make('internal_reference')
                    ->required(),
                TextInput::make('provider')
                    ->required()
                    ->default('clickpesa'),
                TextInput::make('provider_reference'),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                TextInput::make('currency')
                    ->required()
                    ->default('TZS'),
                TextInput::make('payment_method'),
                Select::make('status')
                    ->options(PaymentStatus::class)
                    ->default('pending')
                    ->required(),
                TextInput::make('idempotency_key'),
                DateTimePicker::make('paid_at'),
                TextInput::make('metadata'),
            ]);
    }
}
