<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Titre')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set, callable $get) => filled($get('slug')) ? null : $set('slug', Str::slug((string) $state)))
                    ->columnSpanFull(),
                TextInput::make('slug')
                    ->label('Slug (URL)')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->helperText('Identifiant dans l\'URL, ex: mon-projet'),
                TextInput::make('order')
                    ->label('Ordre d\'affichage')
                    ->required()
                    ->numeric()
                    ->default(0),
                Textarea::make('description')
                    ->label('Description courte')
                    ->required()
                    ->rows(2)
                    ->columnSpanFull(),
                Textarea::make('problem')
                    ->label('Problème')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('solution')
                    ->label('Solution')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('impact')
                    ->label('Impact / Résultats')
                    ->rows(2)
                    ->columnSpanFull(),
                TextInput::make('category')
                    ->label('Catégorie')
                    ->placeholder('ex: Full Stack / IA'),
                TextInput::make('year')
                    ->label('Année')
                    ->numeric()
                    ->placeholder('2024'),
                KeyValue::make('stats')
                    ->label('Statistiques (étiquette → valeur)')
                    ->keyLabel('Indicateur')
                    ->valueLabel('Valeur')
                    ->addActionLabel('Ajouter une stat')
                    ->columnSpanFull(),
                TagsInput::make('technologies')
                    ->label('Technologies')
                    ->placeholder('Ajouter une techno')
                    ->columnSpanFull(),
                TextInput::make('demo_url')
                    ->label('Lien démo')
                    ->url(),
                TextInput::make('github_url')
                    ->label('Lien GitHub')
                    ->url(),
                FileUpload::make('featured_image')
                    ->label('Image principale')
                    ->image()
                    ->disk('public')
                    ->directory('projects')
                    ->columnSpanFull(),
                Toggle::make('featured')
                    ->label('Projet mis en avant'),
            ]);
    }
}
