<?php

namespace App\Filament\Resources\PageTranslations\Schemas;

use App\Filament\Support\MediaOptions;
use App\Models\Page;
use App\Models\PageTranslation;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class PageTranslationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Halaman')
                    ->schema([
                        Select::make('page_id')
                            ->label('Halaman')
                            ->options(self::pageOptions())
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('title')
                            ->label('Judul')
                            ->required()
                            ->maxLength(150),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(150)
                            ->rules(['alpha_dash'])
                            ->rule(fn (?PageTranslation $record) => Rule::unique('page_translations', 'slug')
                                ->ignore($record?->id)
                                ->where('locale', $record?->locale ?? 'id'))
                            ->helperText('Huruf kecil, angka, dan tanda hubung.'),
                        TextInput::make('meta_title')
                            ->label('Meta title')
                            ->maxLength(160),
                        Textarea::make('meta_description')
                            ->label('Meta description')
                            ->rows(2)
                            ->maxLength(300),
                    ])
                    ->columns(2),

                ...self::blockSections(),
            ]);
    }

    /**
     * @return array<string, string>
     */
    private static function pageOptions(): array
    {
        return Page::query()
            ->orderBy('page_key')
            ->get()
            ->mapWithKeys(fn (Page $page): array => [
                $page->id => config("page-blocks.{$page->page_key}.label", $page->page_key),
            ])
            ->all();
    }

    /**
     * @return array<int, Section>
     */
    private static function blockSections(): array
    {
        $pages = [];

        foreach (config('page-blocks', []) as $pageKey => $page) {
            $sections = [];

            foreach ($page['sections'] as $sectionKey => $section) {
                $fields = [
                    Toggle::make("blocks.{$sectionKey}.visible")
                        ->label('Tampilkan bagian ini')
                        ->default(true)
                        ->columnSpanFull(),
                ];

                foreach ($section['fields'] as $field) {
                    $fields[] = self::field("blocks.{$sectionKey}.{$field['key']}", $field);
                }

                $sections[] = Section::make($section['label'])
                    ->schema($fields)
                    ->columns(2)
                    ->collapsible()
                    ->collapsed();
            }

            $pages[] = Section::make($page['label'])
                ->description('Blok konten tetap untuk halaman ini.')
                ->schema($sections)
                ->visible(fn (Get $get): bool => self::pageKey($get('page_id')) === $pageKey)
                ->columns(1);
        }

        return $pages;
    }

    /**
     * @param  array<string, mixed>  $field
     */
    private static function field(string $path, array $field): Component
    {
        $label = $field['label'];
        $required = (bool) ($field['required'] ?? false);

        return match ($field['type']) {
            'textarea' => Textarea::make($path)
                ->label($label)
                ->rows(3)
                ->maxLength(5000)
                ->required($required),
            'media' => Select::make($path)
                ->label($label)
                ->options(fn (): array => MediaOptions::public())
                ->searchable()
                ->placeholder('Belum dipilih'),
            'items' => Repeater::make($path)
                ->label($label)
                ->schema(array_map(
                    fn (array $item): Component => self::field($item['key'], $item),
                    $field['items'],
                ))
                ->columns(2)
                ->defaultItems(0)
                ->collapsible()
                ->dehydrateStateUsing(fn (?array $state): array => array_values($state ?? [])),
            default => TextInput::make($path)
                ->label($label)
                ->maxLength(255)
                ->required($required),
        };
    }

    private static function pageKey(?string $pageId): ?string
    {
        if (blank($pageId)) {
            return null;
        }

        return Page::query()->whereKey($pageId)->value('page_key');
    }
}
