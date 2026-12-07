<?php

namespace App\Filament\Resources\NewsCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NewsCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Kategori berita')
                    ->schema([
                        TextInput::make('slug')->label('Slug')->required()->maxLength(100)->rules(['alpha_dash'])->unique(ignoreRecord: true),
                        TextInput::make('name_id')->label('Nama (ID)')->required()->maxLength(100),
                        TextInput::make('name_en')->label('Nama (EN)')->maxLength(100),
                        TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                    ])
                    ->columns(2),
            ]);
    }
}
