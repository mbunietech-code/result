<?php

namespace App\Filament\School\Resources\SmsMessages;

use App\Filament\School\Resources\SmsMessages\Pages\CreateSmsMessage;
use App\Filament\School\Resources\SmsMessages\Pages\EditSmsMessage;
use App\Filament\School\Resources\SmsMessages\Pages\ListSmsMessages;
use App\Filament\School\Resources\SmsMessages\Schemas\SmsMessageForm;
use App\Filament\School\Resources\SmsMessages\Tables\SmsMessagesTable;
use App\Models\SmsMessage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SmsMessageResource extends Resource
{
    protected static ?string $model = SmsMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return SmsMessageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SmsMessagesTable::configure($table);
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
            'index' => ListSmsMessages::route('/'),
            'create' => CreateSmsMessage::route('/create'),
            'edit' => EditSmsMessage::route('/{record}/edit'),
        ];
    }
}
