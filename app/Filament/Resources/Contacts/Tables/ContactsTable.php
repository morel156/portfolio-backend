<?php

namespace App\Filament\Resources\Contacts\Tables;

use App\Mail\ContactReply;
use App\Models\Contact;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;

class ContactsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'unread' => 'Non lu',
                        'read' => 'Lu',
                        'replied' => 'Répondu',
                        default => $state,
                    })
                    ->color(fn (string $state) => match ($state) {
                        'unread' => 'warning',
                        'read' => 'gray',
                        'replied' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('name')
                    ->label('Nom')
                    ->weight(fn (Contact $r) => $r->status === 'unread' ? 'bold' : null)
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('subject')
                    ->label('Sujet')
                    ->limit(40)
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Reçu le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('replied_at')
                    ->label('Répondu le')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('—')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'unread' => 'Non lu',
                        'read' => 'Lu',
                        'replied' => 'Répondu',
                    ]),
            ])
            ->recordActions([
                Action::make('reply')
                    ->label('Voir / Répondre')
                    ->icon(Heroicon::OutlinedPaperAirplane)
                    ->color('primary')
                    ->modalHeading(fn (Contact $record) => 'Message de ' . $record->name)
                    ->modalSubmitActionLabel('Envoyer la réponse')
                    ->modalWidth('2xl')
                    ->mountUsing(function (Contact $record) {
                        if ($record->status === 'unread') {
                            $record->update(['status' => 'read', 'read_at' => now()]);
                        }
                    })
                    ->schema([
                        Placeholder::make('from')
                            ->label('De')
                            ->content(fn (Contact $record) => new HtmlString(
                                e($record->name) . ' &lt;' . e($record->email) . '&gt;'
                                . ($record->phone ? ' · ' . e($record->phone) : '')
                            )),
                        Placeholder::make('message')
                            ->label('Message reçu')
                            ->content(fn (Contact $record) => $record->message),
                        Textarea::make('reply_body')
                            ->label('Votre réponse')
                            ->rows(8)
                            ->required()
                            ->default(fn (Contact $record) => $record->reply_body)
                            ->helperText('Envoyée par email au client. (Nécessite un SMTP configuré dans .env — sinon loggée.)'),
                    ])
                    ->action(function (array $data, Contact $record) {
                        try {
                            Mail::to($record->email)->send(new ContactReply($record, $data['reply_body']));
                        } catch (\Throwable $e) {
                            Notification::make()
                                ->title('Erreur d\'envoi email')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                            return;
                        }

                        $record->update([
                            'reply_body' => $data['reply_body'],
                            'status' => 'replied',
                            'replied_at' => now(),
                            'read_at' => $record->read_at ?? now(),
                        ]);

                        Notification::make()
                            ->title('Réponse envoyée à ' . $record->name)
                            ->success()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
