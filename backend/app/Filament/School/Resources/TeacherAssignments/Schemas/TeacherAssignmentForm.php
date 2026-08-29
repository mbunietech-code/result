<?php

namespace App\Filament\School\Resources\TeacherAssignments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TeacherAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('school_id')
                    ->relationship('school', 'name')
                    ->required(),
                Select::make('teacher_id')
                    ->relationship('teacher', 'id')
                    ->required(),
                TextInput::make('class_id')
                    ->required()
                    ->numeric(),
                Select::make('subject_id')
                    ->relationship('subject', 'name')
                    ->required(),
                TextInput::make('academic_year_id')
                    ->required()
                    ->numeric(),
                TextInput::make('term_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
