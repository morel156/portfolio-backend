<?php

namespace App\Filament\Resources\BlogPosts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BlogPostForm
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
                    ->unique(ignoreRecord: true),
                TextInput::make('category')
                    ->label('Catégorie')
                    ->required(),
                TextInput::make('author')
                    ->label('Auteur')
                    ->default('Morel GUELLY'),
                Textarea::make('excerpt')
                    ->label('Extrait')
                    ->required()
                    ->rows(2)
                    ->columnSpanFull(),
                RichEditor::make('content')
                    ->label('Contenu')
                    ->required()
                    ->columnSpanFull(),
                TagsInput::make('tags')
                    ->label('Tags')
                    ->columnSpanFull(),
                Section::make('Médias')
                    ->description('Image principale, galerie de photos et vidéo de l\'article.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        FileUpload::make('featured_image')
                            ->label('Image principale')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('blog')
                            ->columnSpanFull(),
                        FileUpload::make('images')
                            ->label('Galerie de photos')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->disk('public')
                            ->directory('blog/gallery')
                            ->helperText('Ajoutez autant de photos que vous voulez.')
                            ->columnSpanFull(),
                        FileUpload::make('video')
                            ->label('Vidéo (fichier)')
                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg', 'video/quicktime'])
                            ->maxSize(102400)
                            ->disk('public')
                            ->directory('blog/videos')
                            ->helperText('MP4, WebM… jusqu\'à 100 Mo.'),
                        TextInput::make('video_url')
                            ->label('Vidéo (lien YouTube / Vimeo)')
                            ->url()
                            ->helperText('Alternative au fichier : collez un lien de vidéo.'),
                    ]),
                TextInput::make('reading_time')
                    ->label('Temps de lecture (min)')
                    ->required()
                    ->numeric()
                    ->default(5),
                TextInput::make('views')
                    ->label('Vues')
                    ->numeric()
                    ->default(0),
                Toggle::make('featured')
                    ->label('À la une')
                    ->default(false),
                Toggle::make('published')
                    ->label('Publié')
                    ->default(true),
                DateTimePicker::make('published_at')
                    ->label('Date de publication')
                    ->default(now()),
            ]);
    }
}
