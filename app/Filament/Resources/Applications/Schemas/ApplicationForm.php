<?php

namespace App\Filament\Resources\Applications\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pelamar')
                    ->schema([
                        TextInput::make('reference')->label('Referensi')->disabled(),
                        TextInput::make('full_name')->label('Nama')->disabled(),
                        TextInput::make('email')->label('Email')->disabled(),
                        TextInput::make('phone')->label('Telepon')->disabled(),
                        TextInput::make('domicile')->label('Domisili')->disabled(),
                        TextInput::make('vacancy.translations.title')
                            ->label('Lowongan')
                            ->disabled(),
                        Textarea::make('experience')->label('Pendidikan / pengalaman')->rows(4)->disabled()->columnSpanFull(),
                        Textarea::make('cover_letter')->label('Surat lamaran')->rows(4)->disabled()->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
