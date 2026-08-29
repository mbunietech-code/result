<?php

namespace App\Filament\School\Resources\SmsTemplates;

use App\Filament\School\Resources\SmsTemplates\Pages\CreateSmsTemplate;
use App\Filament\School\Resources\SmsTemplates\Pages\EditSmsTemplate;
use App\Filament\School\Resources\SmsTemplates\Pages\ListSmsTemplates;
use App\Filament\School\Resources\SmsTemplates\Schemas\SmsTemplateForm;
use App\Filament\School\Resources\SmsTemplates\Tables\SmsTemplatesTable;
use App\Models\SmsTemplate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SmsTemplateResource extends Resource
{
    protected static ?string $model = SmsTemplate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return SmsTemplateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SmsTemplatesTable::configure($table);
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
            'index' => ListSmsTemplates::route('/'),
            'create' => CreateSmsTemplate::route('/create'),
            'edit' => EditSmsTemplate::route('/{record}/edit'),
        ];
    }
}
