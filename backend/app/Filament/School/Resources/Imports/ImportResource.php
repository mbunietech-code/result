<?php

namespace App\Filament\School\Resources\Imports;

use App\Filament\School\Resources\Imports\Pages\CreateImport;
use App\Filament\School\Resources\Imports\Pages\EditImport;
use App\Filament\School\Resources\Imports\Pages\ListImports;
use App\Filament\School\Resources\Imports\Schemas\ImportForm;
use App\Filament\School\Resources\Imports\Tables\ImportsTable;
use App\Models\Import;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ImportResource extends Resource
{
    protected static ?string $model = Import::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ImportForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ImportsTable::configure($table);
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
            'index' => ListImports::route('/'),
            'create' => CreateImport::route('/create'),
            'edit' => EditImport::route('/{record}/edit'),
        ];
    }
}
