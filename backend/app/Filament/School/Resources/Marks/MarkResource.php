<?php

namespace App\Filament\School\Resources\Marks;

use App\Filament\School\Resources\Marks\Pages\CreateMark;
use App\Filament\School\Resources\Marks\Pages\EditMark;
use App\Filament\School\Resources\Marks\Pages\ListMarks;
use App\Filament\School\Resources\Marks\Schemas\MarkForm;
use App\Filament\School\Resources\Marks\Tables\MarksTable;
use App\Models\Mark;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MarkResource extends Resource
{
    protected static ?string $model = Mark::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return MarkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MarksTable::configure($table);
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
            'index' => ListMarks::route('/'),
            'create' => CreateMark::route('/create'),
            'edit' => EditMark::route('/{record}/edit'),
        ];
    }
}
