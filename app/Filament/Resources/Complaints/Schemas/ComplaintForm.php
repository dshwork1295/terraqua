<?php

namespace App\Filament\Resources\Complaints\Schemas;

use App\ComplaintStatus;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ComplaintForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Laporan')
                    ->schema([
                        TextInput::make('ticket_number')->label('Tiket')->disabled(),
                        TextInput::make('category')->label('Kategori')->disabled(),
                        DatePicker::make('occurred_on')->label('Tanggal kejadian')->disabled(),
                        TextInput::make('location')->label('Lokasi')->disabled(),
                        Textarea::make('description')->label('Kronologi')->rows(6)->disabled()->columnSpanFull(),
                        Toggle::make('anonymous')->label('Anonim')->disabled(),
                        TextInput::make('name')->label('Nama')->disabled(),
                        TextInput::make('email')->label('Email')->disabled(),
                        TextInput::make('phone')->label('Telepon')->disabled(),
                    ])
                    ->columns(2),
                Section::make('Penanganan')
                    ->schema([
                        Select::make('status')
                            ->label('Status')
                            ->options(collect(ComplaintStatus::cases())
                                ->mapWithKeys(fn (ComplaintStatus $status): array => [$status->value => $status->label()])
                                ->all())
                            ->required(),
                        Select::make('assignee_id')
                            ->label('Ditugaskan kepada')
                            ->options(fn (): array => User::query()->where('active', true)->orderBy('name')->pluck('name', 'id')->all())
                            ->searchable(),
                        TextInput::make('first_response_due_at')->label('Tenggat respons pertama')->disabled(),
                        TextInput::make('resolution_due_at')->label('Tenggat penyelesaian')->disabled(),
                    ])
                    ->columns(2),
            ]);
    }
}
