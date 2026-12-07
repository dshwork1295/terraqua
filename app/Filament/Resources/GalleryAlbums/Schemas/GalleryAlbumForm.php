<?php

namespace App\Filament\Resources\GalleryAlbums\Schemas;

use App\Filament\Support\MediaOptions;
use App\Filament\Support\StatusOptions;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryAlbumForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Album')
                    ->schema([
                        Select::make('cover_id')
                            ->label('Foto sampul')
                            ->options(fn (): array => MediaOptions::public())
                            ->searchable(),
                        TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                        Select::make('status')
                            ->label('Status')
                            ->options(StatusOptions::all())
                            ->default('draft')
                            ->required(),
                    ])
                    ->columns(2),
                Section::make('Terjemahan')
                    ->schema([
                        Repeater::make('translations')
                            ->relationship()
                            ->schema([
                                Select::make('locale')->label('Bahasa')->options(['id' => 'Indonesia', 'en' => 'English'])->required(),
                                TextInput::make('title')->label('Judul')->required()->maxLength(150),
                                TextInput::make('slug')->label('Slug')->required()->maxLength(150)->rules(['alpha_dash']),
                                Textarea::make('description')->label('Deskripsi')->rows(3)->maxLength(1000),
                            ])
                            ->columns(2)
                            ->itemLabel(fn (array $state): string => ($state['locale'] ?? '?').' · '.($state['title'] ?? 'Terjemahan'))
                            ->collapsible()
                            ->defaultItems(0)
                            ->addActionLabel('Tambah bahasa'),
                    ]),
            ]);
    }
}
