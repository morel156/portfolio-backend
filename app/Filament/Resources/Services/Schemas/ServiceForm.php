<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceForm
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
                    ->label('Slug (ancre URL)')
                    ->helperText('ex: developpement-full-stack'),
                TextInput::make('icon')
                    ->label('Icône')
                    ->helperText('Nom d\'icône, ex: FiCode, SiLaravel'),
                Textarea::make('description')
                    ->label('Description')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                TagsInput::make('technologies')
                    ->label('Technologies')
                    ->columnSpanFull(),
                Textarea::make('gain')
                    ->label('Bénéfice client')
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
