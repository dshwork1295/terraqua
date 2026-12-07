<?php

namespace App\Filament\Resources\Documents\Schemas;

use App\DocumentStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Dokumen')
                    ->schema([
                        TextInput::make('title')->label('Judul')->required()->maxLength(200),
                        TextInput::make('category')->label('Kategori')->maxLength(100),
                        TextInput::make('version')->label('Versi')->required()->maxLength(32)->default('1.0'),
                        DatePicker::make('effective_date')->label('Tanggal berlaku'),
                        Select::make('status')
                            ->label('Status')
                            ->options(collect(DocumentStatus::cases())
                                ->mapWithKeys(fn (DocumentStatus $status): array => [$status->value => $status->label()])
                                ->all())
                            ->default('draft')
                            ->required(),
                        FileUpload::make('file_path')
                            ->label('Berkas PDF')
                            ->disk('local')
                            ->directory('documents')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
