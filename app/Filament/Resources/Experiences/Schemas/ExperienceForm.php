<?php

namespace App\Filament\Resources\Experiences\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('company')
                    ->label('Entreprise')
                    ->required(),
                TextInput::make('position')
                    ->label('Poste')
                    ->required(),
                Textarea::make('description')
                    ->label('Description')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                TextInput::make('period')
                    ->label('Période (texte affiché)')
                    ->placeholder('2026 — Présent'),
                TextInput::make('location')
                    ->label('Lieu'),
                TagsInput::make('tags')
                    ->label('Technologies / Tags')
                    ->columnSpanFull(),
                DatePicker::make('start_date')
                    ->label('Date de début')
                    ->required(),
                DatePicker::make('end_date')
                    ->label('Date de fin'),
                Toggle::make('current')
                    ->label('Poste actuel'),
                TextInput::make('order')
                    ->label('Ordre')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
