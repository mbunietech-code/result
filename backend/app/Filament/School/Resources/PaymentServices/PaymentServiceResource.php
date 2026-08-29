<?php

namespace App\Filament\School\Resources\PaymentServices;

use App\Filament\School\Resources\PaymentServices\Pages\CreatePaymentService;
use App\Filament\School\Resources\PaymentServices\Pages\EditPaymentService;
use App\Filament\School\Resources\PaymentServices\Pages\ListPaymentServices;
use App\Filament\School\Resources\PaymentServices\Schemas\PaymentServiceForm;
use App\Filament\School\Resources\PaymentServices\Tables\PaymentServicesTable;
use App\Models\PaymentService;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PaymentServiceResource extends Resource
{
    protected static ?string $model = PaymentService::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PaymentServiceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaymentServicesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPaymentServices::route('/'),
            'create' => CreatePaymentService::route('/create'),
            'edit' => EditPaymentService::route('/{record}/edit'),
        ];
    }
}
