<?php

namespace App\Filament\School\Resources\Examinations\Schemas;

use App\Enums\ExaminationStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ExaminationForm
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
                Select::make('academic_year_id')
                    ->relationship('academicYear', 'name')
                    ->required(),
                Select::make('term_id')
                    ->relationship('term', 'name')
                    ->required(),
                Select::make('grading_scheme_id')
                    ->relationship('gradingScheme', 'name'),
                TextInput::make('name')
                    ->required(),
                TextInput::make('type'),
                Textarea::make('description')
                    ->columnSpanFull(),
                DatePicker::make('start_date'),
                DatePicker::make('end_date'),
                TextInput::make('pass_average')
                    ->numeric(),
                Toggle::make('ranking_enabled'),
                Select::make('status')
                    ->options(ExaminationStatus::class)
                    ->default('draft')
                    ->required(),
                DateTimePicker::make('published_at'),
                TextInput::make('created_by')
                    ->numeric(),
                TextInput::make('approved_by')
                    ->numeric(),
            ]);
    }
}
