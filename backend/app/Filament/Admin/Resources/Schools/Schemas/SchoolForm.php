<?php

namespace App\Filament\Admin\Resources\Schools\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SchoolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('public_id')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('code')
                    ->required(),
                TextInput::make('registration_number'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('phone')
                    ->tel(),
                Textarea::make('address')
                    ->columnSpanFull(),
                TextInput::make('region'),
                TextInput::make('district'),
                TextInput::make('logo_path'),
                TextInput::make('timezone')
                    ->required()
                    ->default('Africa/Dar_es_Salaam'),
                TextInput::make('status')
                    ->required()
                    ->default('active'),
            ]);
    }
}
