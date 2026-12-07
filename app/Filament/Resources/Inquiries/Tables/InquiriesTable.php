<?php

namespace App\Filament\Resources\Inquiries\Tables;

use App\InquiryStatus;
use App\PartnershipType;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class InquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')->label('Referensi')->searchable()->copyable(),
                TextColumn::make('company')->label('Perusahaan')->searchable(),
                TextColumn::make('name')->label('Nama')->searchable(),
                TextColumn::make('partnership_type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (PartnershipType $state): string => $state->label()),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (InquiryStatus $state): string => $state->label())
                    ->color(fn (InquiryStatus $state): string => $state === InquiryStatus::New ? 'warning' : 'gray'),
                TextColumn::make('created_at')->label('Masuk')->dateTime('d M Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(InquiryStatus::cases())
                        ->mapWithKeys(fn (InquiryStatus $status): array => [$status->value => $status->label()])
                        ->all()),
                SelectFilter::make('partnership_type')
                    ->label('Jenis kerja sama')
                    ->options(collect(PartnershipType::cases())
                        ->mapWithKeys(fn (PartnershipType $type): array => [$type->value => $type->label()])
                        ->all()),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
