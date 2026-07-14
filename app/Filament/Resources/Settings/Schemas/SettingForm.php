<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('group')
                    ->label('Groupe')
                    ->required()
                    ->helperText('ex: hero, navbar, contact, footer, social, seo'),
                TextInput::make('key')
                    ->label('Clé')
                    ->required(),
                Textarea::make('value')
                    ->label('Valeur')
                    ->rows(6)
                    ->helperText('Texte simple, ou JSON pour les objets/listes (type = json).')
                    ->columnSpanFull(),
                TextInput::make('type')
                    ->label('Type')
                    ->required()
                    ->default('text')
                    ->helperText('text ou json'),
            ]);
    }
}
