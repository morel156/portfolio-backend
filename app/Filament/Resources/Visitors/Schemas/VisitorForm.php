<?php

namespace App\Filament\Resources\Visitors\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class VisitorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('session_id'),
                TextInput::make('path')
                    ->required()
                    ->default('/'),
                TextInput::make('referrer'),
                TextInput::make('ip'),
                Textarea::make('user_agent')
                    ->columnSpanFull(),
                TextInput::make('device'),
                TextInput::make('browser'),
                TextInput::make('country'),
                TextInput::make('city'),
            ]);
    }
}
