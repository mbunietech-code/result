<?php

namespace App\Filament\School\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StudentForm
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
                    ->relationship('user', 'name'),
                TextInput::make('admission_number')
                    ->required(),
                TextInput::make('first_name')
                    ->required(),
                TextInput::make('middle_name'),
                TextInput::make('last_name')
                    ->required(),
                TextInput::make('gender'),
                DatePicker::make('date_of_birth'),
                Select::make('current_class_id')
                    ->relationship('currentClass', 'name'),
                Select::make('current_section_id')
                    ->relationship('currentSection', 'name'),
                TextInput::make('status')
                    ->required()
                    ->default('active'),
            ]);
    }
}
