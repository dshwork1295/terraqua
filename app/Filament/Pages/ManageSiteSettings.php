<?php

namespace App\Filament\Pages;

use App\Filament\Support\MediaOptions;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSiteSettings extends Page
{
    protected string $view = 'filament.pages.manage-site-settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?int $navigationSort = 80;

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);

        $this->form->fill(SiteSetting::current()->toArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas situs')
                    ->schema([
                        TextInput::make('site_name')
                            ->label('Nama situs')
                            ->required()
                            ->maxLength(100),
                        Select::make('logo_id')
                            ->label('Logo')
                            ->options(fn (): array => MediaOptions::public())
                            ->searchable(),
                        Select::make('default_locale')
                            ->label('Bahasa default')
                            ->options(['id' => 'Indonesia', 'en' => 'English'])
                            ->default('id')
                            ->required(),
                    ])
                    ->columns(2),
                Section::make('Kontak resmi')
                    ->description('Kosongkan kanal yang belum disahkan. Tombol publik hanya muncul jika nilainya terisi.')
                    ->schema([
                        Textarea::make('contacts.address')
                            ->label('Alamat')
                            ->rows(3)
                            ->maxLength(500),
                        TextInput::make('contacts.office_hours')
                            ->label('Jam layanan')
                            ->maxLength(150),
                        TextInput::make('contacts.email')
                            ->label('Email')
                            ->email()
                            ->maxLength(254),
                        TextInput::make('contacts.phone')
                            ->label('Telepon')
                            ->tel()
                            ->maxLength(30),
                        TextInput::make('contacts.whatsapp')
                            ->label('WhatsApp')
                            ->maxLength(30)
                            ->helperText('Nomor internasional, mis. +62812...'),
                        TextInput::make('contacts.map_url')
                            ->label('Tautan peta')
                            ->url()
                            ->maxLength(2048),
                        TextInput::make('contacts.map_embed_url')
                            ->label('URL embed peta')
                            ->url()
                            ->maxLength(2048)
                            ->helperText('Kosongkan jika koordinat belum disahkan.'),
                    ])
                    ->columns(2),
                Section::make('Media sosial')
                    ->schema([
                        Repeater::make('social_links')
                            ->label('Tautan aktif')
                            ->schema([
                                TextInput::make('label')
                                    ->label('Nama')
                                    ->required()
                                    ->maxLength(50),
                                TextInput::make('url')
                                    ->label('URL')
                                    ->url()
                                    ->required()
                                    ->maxLength(2048),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->collapsible()
                            ->dehydrateStateUsing(fn (?array $state): array => array_values($state ?? [])),
                    ]),
                Section::make('Footer dan SEO')
                    ->schema([
                        TextInput::make('footer.copyright')
                            ->label('Teks hak cipta')
                            ->maxLength(150)
                            ->helperText('Tahun ditambahkan otomatis jika kosong.'),
                        Textarea::make('footer.note')
                            ->label('Catatan footer')
                            ->rows(2)
                            ->maxLength(300),
                        TextInput::make('seo_defaults.meta_title')
                            ->label('Meta title default')
                            ->maxLength(160),
                        Textarea::make('seo_defaults.meta_description')
                            ->label('Meta description default')
                            ->rows(2)
                            ->maxLength(300),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);

        $data = $this->form->getState();

        SiteSetting::current()->update($data);

        Notification::make()
            ->success()
            ->title('Pengaturan situs disimpan')
            ->send();
    }
}
