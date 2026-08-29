<?php

namespace App\Filament\School\Resources\Imports\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ImportForm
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
                TextInput::make('user_id')
                    ->numeric(),
                TextInput::make('type')
                    ->required(),
                TextInput::make('original_filename'),
                TextInput::make('stored_path'),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
                TextInput::make('total_rows')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('processed_rows')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('failed_rows')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('errors'),
            ]);
    }
}
