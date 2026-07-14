<?php

namespace App\Filament\Resources\Skills\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SkillForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nom')
                    ->required(),
                Select::make('category')
                    ->label('Catégorie')
                    ->required()
                    ->options([
                        'frontend' => 'Frontend',
                        'backend' => 'Backend',
                        'data' => 'Data',
                        'devops' => 'DevOps',
                        'tools' => 'Outils',
                    ])
                    ->native(false),
                TextInput::make('proficiency')
                    ->label('Niveau (0-100)')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->default(80),
                TextInput::make('order')
                    ->label('Ordre')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
