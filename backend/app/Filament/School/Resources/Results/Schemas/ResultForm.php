<?php

namespace App\Filament\School\Resources\Results\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ResultForm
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
                Select::make('examination_id')
                    ->relationship('examination', 'name')
                    ->required(),
                Select::make('student_id')
                    ->relationship('student', 'id')
                    ->required(),
                TextInput::make('grading_scheme_id')
                    ->numeric(),
                TextInput::make('total_marks')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('average')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('grade'),
                TextInput::make('grade_points')
                    ->numeric(),
                TextInput::make('position')
                    ->numeric(),
                TextInput::make('position_out_of')
                    ->numeric(),
                Toggle::make('passed'),
                TextInput::make('analysis'),
                TextInput::make('status')
                    ->required()
                    ->default('draft'),
                DateTimePicker::make('published_at'),
            ]);
    }
}
