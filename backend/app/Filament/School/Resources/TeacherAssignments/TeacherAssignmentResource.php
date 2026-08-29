<?php

namespace App\Filament\School\Resources\TeacherAssignments;

use App\Filament\School\Resources\TeacherAssignments\Pages\CreateTeacherAssignment;
use App\Filament\School\Resources\TeacherAssignments\Pages\EditTeacherAssignment;
use App\Filament\School\Resources\TeacherAssignments\Pages\ListTeacherAssignments;
use App\Filament\School\Resources\TeacherAssignments\Schemas\TeacherAssignmentForm;
use App\Filament\School\Resources\TeacherAssignments\Tables\TeacherAssignmentsTable;
use App\Models\TeacherAssignment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TeacherAssignmentResource extends Resource
{
    protected static ?string $model = TeacherAssignment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return TeacherAssignmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TeacherAssignmentsTable::configure($table);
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
            'index' => ListTeacherAssignments::route('/'),
            'create' => CreateTeacherAssignment::route('/create'),
            'edit' => EditTeacherAssignment::route('/{record}/edit'),
        ];
    }
}
