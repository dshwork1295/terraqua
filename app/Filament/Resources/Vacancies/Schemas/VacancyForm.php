<?php

namespace App\Filament\Resources\Vacancies\Schemas;

use App\ContentStatus;
use App\Filament\Support\StatusOptions;
use App\VacancyStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VacancyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Lowongan')
                    ->schema([
                        TextInput::make('department')->label('Departemen')->required()->maxLength(100),
                        TextInput::make('location')->label('Lokasi')->required()->maxLength(100)->default('Membalong, Pulau Belitung'),
                        TextInput::make('employment_type')->label('Jenis kerja')->required()->maxLength(60)->default('Full-time'),
                        DatePicker::make('open_at')->label('Dibuka')->required()->default(fn (): string => now()->setTimezone(config('app.display_timezone'))->toDateString()),
                        DatePicker::make('close_at')->label('Ditutup'),
                        Select::make('status')
                            ->label('Status')
                            ->options(collect(VacancyStatus::cases())
                                ->mapWithKeys(fn (VacancyStatus $status): array => [$status->value => $status->label()])
                                ->all())
                            ->default('draft')
                            ->required(),
                    ])
                    ->columns(2),
                Section::make('Terjemahan')
                    ->schema([
                        Repeater::make('translations')
                            ->relationship()
                            ->schema([
                                Select::make('locale')->label('Bahasa')->options(['id' => 'Indonesia', 'en' => 'English'])->required(),
                                TextInput::make('title')->label('Judul')->required()->maxLength(150),
                                TextInput::make('slug')->label('Slug')->required()->maxLength(150)->rules(['alpha_dash']),
                                Select::make('status')
                                    ->label('Status terjemahan')
                                    ->options(StatusOptions::all())
                                    ->default(ContentStatus::Published->value)
                                    ->required(),
                                Textarea::make('summary')->label('Ringkasan')->rows(2)->maxLength(500),
                                Textarea::make('responsibilities')->label('Tanggung jawab')->rows(4)->maxLength(3000),
                                Textarea::make('qualifications')->label('Kualifikasi')->rows(4)->maxLength(3000),
                                Textarea::make('instructions')->label('Cara melamar')->rows(3)->maxLength(2000),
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
