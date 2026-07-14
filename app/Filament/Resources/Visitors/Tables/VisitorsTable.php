<?php

namespace App\Filament\Resources\Visitors\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class VisitorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('path')
                    ->label('Page')
                    ->searchable(),
                TextColumn::make('referrer')
                    ->label('Provenance')
                    ->placeholder('Direct')
                    ->limit(30)
                    ->toggleable(),
                TextColumn::make('device')
                    ->label('Appareil')
                    ->badge(),
                TextColumn::make('browser')
                    ->label('Navigateur')
                    ->toggleable(),
                TextColumn::make('country')
                    ->label('Pays')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('ip')
                    ->label('IP')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('device')
                    ->label('Appareil')
                    ->options([
                        'desktop' => 'Desktop',
                        'mobile' => 'Mobile',
                        'tablet' => 'Tablet',
                    ]),
            ]);
    }
}
