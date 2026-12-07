<?php

namespace App\Filament\Resources\NewsTags\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NewsTagForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Tag berita')
                    ->schema([
                        TextInput::make('slug')->label('Slug')->required()->maxLength(100)->rules(['alpha_dash'])->unique(ignoreRecord: true),
                        TextInput::make('name_id')->label('Nama (ID)')->required()->maxLength(100),
                        TextInput::make('name_en')->label('Nama (EN)')->maxLength(100),
                    ])
                    ->columns(2),
            ]);
    }
}
