<?php

namespace App\Filament\Widgets;

use App\ContentStatus;
use App\MediaVisibility;
use App\Models\GalleryItem;
use App\Models\MediaAsset;
use App\Models\PageTranslation;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContentOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Halaman terbit', PageTranslation::query()->where('status', ContentStatus::Published)->count())
                ->description('Halaman yang dapat dibaca publik')
                ->color('success'),
            Stat::make('Draf halaman', PageTranslation::query()->where('status', ContentStatus::Draft)->count())
                ->description('Belum diterbitkan')
                ->color('warning'),
            Stat::make('Media publik', MediaAsset::query()->where('visibility', MediaVisibility::Public)->count())
                ->description('Aset editorial yang dapat dipakai halaman'),
            Stat::make('Item galeri terbit', GalleryItem::query()->where('status', ContentStatus::Published)->count())
                ->description('Foto/video yang tampil di galeri'),
        ];
    }
}
