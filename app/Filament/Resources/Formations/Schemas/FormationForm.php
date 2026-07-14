<?php

namespace App\Filament\Resources\Formations\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FormationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Titre / Diplôme')
                    ->required(),
                TextInput::make('institution')
                    ->label('Établissement')
                    ->required(),
                TextInput::make('field_of_study')
                    ->label('Domaine'),
                TextInput::make('year')
                    ->label('Année')
                    ->numeric()
                    ->required(),
                TextInput::make('badge')
                    ->label('Badge / Statut')
                    ->placeholder('Terminé, Certifié, à venir…'),
                Textarea::make('description')
                    ->label('Description')
                    ->rows(2)
                    ->columnSpanFull(),
                TextInput::make('order')
                    ->label('Ordre')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
