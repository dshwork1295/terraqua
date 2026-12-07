<?php

namespace App\Filament\Resources\Inquiries\Schemas;

use App\InquiryStatus;
use App\Models\Product;
use App\Models\User;
use App\PartnershipType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pengirim')
                    ->schema([
                        TextInput::make('reference')->label('Referensi')->disabled(),
                        TextInput::make('name')->label('Nama')->disabled(),
                        TextInput::make('company')->label('Perusahaan')->disabled(),
                        TextInput::make('email')->label('Email')->disabled(),
                        TextInput::make('phone')->label('Telepon')->disabled(),
                    ])
                    ->columns(2),
                Section::make('Permintaan')
                    ->schema([
                        Select::make('partnership_type')
                            ->label('Jenis kerja sama')
                            ->options(collect(PartnershipType::cases())
                                ->mapWithKeys(fn (PartnershipType $type): array => [$type->value => $type->label()])
                                ->all())
                            ->disabled(),
                        Select::make('product_id')
                            ->label('Produk')
                            ->options(fn (): array => Product::query()
                                ->with('translations')
                                ->get()
                                ->mapWithKeys(fn (Product $product): array => [
                                    $product->id => $product->translations->firstWhere('locale', 'id')?->name ?? $product->id,
                                ])
                                ->all())
                            ->disabled(),
                        TextInput::make('requirements')->label('Kebutuhan volume/ukuran')->disabled()->columnSpanFull(),
                        Textarea::make('message')->label('Pesan')->rows(5)->disabled()->columnSpanFull(),
                        TextInput::make('consent_at')->label('Persetujuan privasi')->disabled(),
                        TextInput::make('privacy_version')->label('Versi pemberitahuan')->disabled(),
                    ])
                    ->columns(2),
                Section::make('Tindak lanjut')
                    ->schema([
                        Select::make('status')
                            ->label('Status')
                            ->options(collect(InquiryStatus::cases())
                                ->mapWithKeys(fn (InquiryStatus $status): array => [$status->value => $status->label()])
                                ->all())
                            ->required(),
                        Select::make('assigned_to')
                            ->label('Ditugaskan kepada')
                            ->options(fn (): array => User::query()->where('active', true)->orderBy('name')->pluck('name', 'id')->all())
                            ->searchable(),
                        Textarea::make('admin_note')
                            ->label('Catatan tindak lanjut')
                            ->rows(4)
                            ->maxLength(2000)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
