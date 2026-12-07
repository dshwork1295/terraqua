<?php

namespace App\Filament\Resources\NewsArticles\Schemas;

use App\Filament\Support\MediaOptions;
use App\Filament\Support\StatusOptions;
use App\Models\NewsCategory;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NewsArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Artikel')
                    ->schema([
                        Select::make('cover_id')
                            ->label('Foto sampul')
                            ->options(fn (): array => MediaOptions::public())
                            ->searchable(),
                        Select::make('category_id')
                            ->label('Kategori')
                            ->options(fn (): array => NewsCategory::query()->orderBy('name_id')->pluck('name_id', 'id')->all())
                            ->searchable(),
                        Select::make('tags')
                            ->label('Tag')
                            ->multiple()
                            ->relationship('tags', 'name_id')
                            ->preload(),
                        DateTimePicker::make('published_at')
                            ->label('Tanggal terbit')
                            ->seconds(false)
                            ->default(now()),
                        Select::make('status')
                            ->label('Status')
                            ->options(StatusOptions::all())
                            ->default('draft')
                            ->required(),
                        Toggle::make('featured')
                            ->label('Artikel unggulan'),
                        Toggle::make('is_official')
                            ->label('Pengumuman resmi'),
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
                                TextInput::make('title')
                                    ->label('Judul')
                                    ->required()
                                    ->maxLength(200),
                                TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->maxLength(200)
                                    ->rules(['alpha_dash']),
                                Textarea::make('excerpt')
                                    ->label('Ringkasan')
                                    ->rows(2)
                                    ->maxLength(400),
                                Textarea::make('content')
                                    ->label('Isi artikel')
                                    ->rows(10)
                                    ->required()
                                    ->maxLength(20000)
                                    ->helperText('Teks biasa; baris baru dipertahankan.'),
                                TextInput::make('meta_title')->label('Meta title')->maxLength(160),
                                Textarea::make('meta_description')->label('Meta description')->rows(2)->maxLength(300),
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
