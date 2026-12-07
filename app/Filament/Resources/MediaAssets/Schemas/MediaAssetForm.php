<?php

namespace App\Filament\Resources\MediaAssets\Schemas;

use App\MediaVisibility;
use App\ScanStatus;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MediaAssetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Berkas')
                    ->schema([
                        FileUpload::make('storage_key')
                            ->label('Unggah gambar')
                            ->disk('public')
                            ->directory('media')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(5120)
                            ->required()
                            ->columnSpanFull()
                            ->helperText('JPG, PNG, atau WebP maksimal 5 MB.'),
                        TextInput::make('alt')
                            ->label('Teks alternatif')
                            ->required()
                            ->maxLength(200)
                            ->helperText('Deskripsikan isi gambar untuk pembaca layar.'),
                        TextInput::make('caption')
                            ->label('Keterangan')
                            ->maxLength(255),
                    ])
                    ->columns(2),
                Section::make('Status')
                    ->schema([
                        Select::make('visibility')
                            ->label('Visibilitas')
                            ->options(fn (): array => auth()->user()?->isAdmin()
                                ? collect(MediaVisibility::cases())
                                    ->mapWithKeys(fn (MediaVisibility $case): array => [$case->value => $case->label()])
                                    ->all()
                                : [MediaVisibility::Public->value => MediaVisibility::Public->label()])
                            ->default(MediaVisibility::Public->value)
                            ->required(),
                        Select::make('scan_status')
                            ->label('Pemeriksaan berkas')
                            ->options(collect(ScanStatus::cases())
                                ->mapWithKeys(fn (ScanStatus $case): array => [$case->value => $case->label()])
                                ->all())
                            ->default(ScanStatus::Clean->value)
                            ->disabled(fn (): bool => ! auth()->user()?->isAdmin())
                            ->dehydrated()
                            ->visible(fn (): bool => (bool) auth()->user()?->isAdmin()),
                    ])
                    ->columns(2),
            ]);
    }
}
