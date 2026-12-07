<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Support\StatusOptions;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Produk')
                    ->schema([
                        TextInput::make('species')
                            ->label('Spesies')
                            ->maxLength(100)
                            ->helperText('Kosongkan jika spesies belum disahkan.'),
                        TextInput::make('origin')
                            ->label('Asal')
                            ->maxLength(150)
                            ->default('Membalong, Pulau Belitung'),
                        Select::make('status')
                            ->label('Status')
                            ->options(StatusOptions::all())
                            ->default('draft')
                            ->required(),
                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2),

                Section::make('Terjemahan')
                    ->schema([
                        Repeater::make('translations')
                            ->label('Konten per bahasa')
                            ->relationship()
                            ->schema([
                                Select::make('locale')
                                    ->label('Bahasa')
                                    ->options(['id' => 'Indonesia', 'en' => 'English'])
                                    ->required(),
                                TextInput::make('name')
                                    ->label('Nama produk')
                                    ->required()
                                    ->maxLength(150),
                                TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->maxLength(150)
                                    ->rules(['alpha_dash']),
                                Textarea::make('description')
                                    ->label('Deskripsi')
                                    ->rows(4)
                                    ->maxLength(3000),
                                TextInput::make('size_note')
                                    ->label('Catatan ukuran')
                                    ->maxLength(200),
                                Repeater::make('specifications')
                                    ->label('Spesifikasi')
                                    ->schema([
                                        TextInput::make('label')->label('Label')->required()->maxLength(80),
                                        TextInput::make('value')->label('Nilai')->required()->maxLength(120),
                                    ])
                                    ->columns(2)
                                    ->defaultItems(0)
                                    ->collapsible()
                                    ->dehydrateStateUsing(fn (?array $state): array => array_values($state ?? [])),
                                TextInput::make('meta_title')->label('Meta title')->maxLength(160),
                                Textarea::make('meta_description')->label('Meta description')->rows(2)->maxLength(300),
                            ])
                            ->columns(2)
                            ->itemLabel(fn (array $state): string => ($state['locale'] ?? '?').' · '.($state['name'] ?? 'Terjemahan'))
                            ->collapsible()
                            ->defaultItems(0)
                            ->addActionLabel('Tambah bahasa'),
                    ]),
            ]);
    }
}
