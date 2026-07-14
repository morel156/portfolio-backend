<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('author_name')
                    ->label('Nom du client')
                    ->required(),
                TextInput::make('author_role')
                    ->label('Poste / Entreprise')
                    ->required(),
                Textarea::make('content')
                    ->label('Témoignage')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),
                Select::make('rating')
                    ->label('Note')
                    ->options([1 => '★', 2 => '★★', 3 => '★★★', 4 => '★★★★', 5 => '★★★★★'])
                    ->default(5)
                    ->native(false)
                    ->required(),
                TextInput::make('author_avatar')
                    ->label('URL avatar'),
                TextInput::make('order')
                    ->label('Ordre')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('published')
                    ->label('Publié')
                    ->default(true),
            ]);
    }
}
