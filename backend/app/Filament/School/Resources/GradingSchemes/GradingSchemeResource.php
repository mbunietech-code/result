<?php

namespace App\Filament\School\Resources\GradingSchemes;

use App\Filament\School\Resources\GradingSchemes\Pages\CreateGradingScheme;
use App\Filament\School\Resources\GradingSchemes\Pages\EditGradingScheme;
use App\Filament\School\Resources\GradingSchemes\Pages\ListGradingSchemes;
use App\Filament\School\Resources\GradingSchemes\Schemas\GradingSchemeForm;
use App\Filament\School\Resources\GradingSchemes\Tables\GradingSchemesTable;
use App\Models\GradingScheme;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GradingSchemeResource extends Resource
{
    protected static ?string $model = GradingScheme::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return GradingSchemeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GradingSchemesTable::configure($table);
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
            'index' => ListGradingSchemes::route('/'),
            'create' => CreateGradingScheme::route('/create'),
            'edit' => EditGradingScheme::route('/{record}/edit'),
        ];
    }
}
