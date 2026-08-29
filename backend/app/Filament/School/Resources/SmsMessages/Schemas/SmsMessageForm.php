<?php

namespace App\Filament\School\Resources\SmsMessages\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SmsMessageForm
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
                TextInput::make('parent_id')
                    ->numeric(),
                Select::make('student_id')
                    ->relationship('student', 'id'),
                Select::make('template_id')
                    ->relationship('template', 'name'),
                TextInput::make('type'),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                Textarea::make('message')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('provider')
                    ->required()
                    ->default('beem'),
                TextInput::make('provider_message_id'),
                TextInput::make('status')
                    ->required()
                    ->default('queued'),
                TextInput::make('cost')
                    ->numeric()
                    ->prefix('$'),
                DateTimePicker::make('sent_at'),
                DateTimePicker::make('delivered_at'),
                Textarea::make('failure_reason')
                    ->columnSpanFull(),
            ]);
    }
}
