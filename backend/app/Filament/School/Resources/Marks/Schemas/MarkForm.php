<?php

namespace App\Filament\School\Resources\Marks\Schemas;

use App\Enums\MarkStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MarkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('school_id')
                    ->relationship('school', 'name')
                    ->required(),
                Select::make('examination_id')
                    ->relationship('examination', 'name')
                    ->required(),
                Select::make('examination_subject_id')
                    ->relationship('examinationSubject', 'id')
                    ->required(),
                Select::make('student_id')
                    ->relationship('student', 'id')
                    ->required(),
                Select::make('teacher_id')
                    ->relationship('teacher', 'id'),
                TextInput::make('mark')
                    ->required()
                    ->numeric(),
                Select::make('status')
                    ->options(MarkStatus::class)
                    ->default('draft')
                    ->required(),
                DateTimePicker::make('submitted_at'),
            ]);
    }
}
