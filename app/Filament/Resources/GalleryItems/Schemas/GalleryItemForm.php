<?php

namespace App\Filament\Resources\GalleryItems\Schemas;

use App\Filament\Support\MediaOptions;
use App\Models\GalleryAlbum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Item galeri')
                    ->schema([
                        Select::make('album_id')
                            ->label('Album')
                            ->options(fn (): array => GalleryAlbum::query()
                                ->with('translations')
                                ->get()
                                ->mapWithKeys(fn (GalleryAlbum $album): array => [
                                    $album->id => $album->translations->firstWhere('locale', 'id')?->title ?? 'Album',
                                ])
                                ->all())
                            ->searchable(),
                        Select::make('media_id')
                            ->label('Media')
                            ->options(fn (): array => MediaOptions::public())
                            ->searchable()
                            ->required(),
                        TextInput::make('caption')
                            ->label('Keterangan')
                            ->maxLength(255),
                        TextInput::make('caption_en')
                            ->label('Caption (English)')
                            ->maxLength(255),
                        TextInput::make('video_url')
                            ->label('URL video (opsional)')
                            ->url()
                            ->maxLength(2048)
                            ->helperText('Hanya tautan embed yang disetujui; video tidak autoplay.'),
                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2),
            ]);
    }
}
