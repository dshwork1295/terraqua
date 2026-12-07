<?php

namespace App\Filament\Resources\SlaPolicies\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SlaPolicyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Kebijakan SLA')
                    ->schema([
                        TextInput::make('category')->label('Kategori')->required()->maxLength(60),
                        TextInput::make('response_hours')->label('Respons pertama (jam)')->numeric()->required()->default(24),
                        TextInput::make('resolution_hours')->label('Penyelesaian (jam)')->numeric()->required()->default(168),
                        TextInput::make('calendar')->label('Kalender')->default('service')->maxLength(32),
                        TextInput::make('version')->label('Versi')->numeric()->default(1),
                        Toggle::make('active')->label('Aktif')->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
