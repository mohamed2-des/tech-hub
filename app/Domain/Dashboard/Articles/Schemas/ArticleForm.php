<?php

namespace App\Domain\Dashboard\Articles\Schemas;

use App\Enums\Article\ArticleSourceEnum;
use App\Enums\Shared\LangEnum;
use App\Models\Article\Article;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

/**
 * An article is written in one language: the admin picks it first and only that
 * language's title, excerpt and body are shown. RSS items inherit language and
 * body-less content from their feed, so those parts are read-only for them.
 */
class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.articles.source_section'))
                    ->columnSpanFull()
                    ->visible(fn (?Article $record): bool => self::isRss($record))
                    ->schema([
                        Grid::make(2)->schema([
                            TextEntry::make('source_name')
                                ->label(__('dashboard.articles.source_name')),
                            TextEntry::make('source_url')
                                ->label(__('dashboard.articles.source_url'))
                                ->url(fn (?Article $record): ?string => $record?->source_url, shouldOpenInNewTab: true)
                                ->limit(80)
                                ->color('primary'),
                        ]),
                    ]),

                Section::make(__('dashboard.articles.content'))
                    ->columnSpanFull()
                    ->schema([
                        Select::make('lang')
                            ->label(__('dashboard.articles.lang'))
                            ->options([
                                LangEnum::ARABIC->value => __('dashboard.lang_options.ar'),
                                LangEnum::ENGLISH->value => __('dashboard.lang_options.en'),
                            ])
                            ->default(LangEnum::ARABIC->value)
                            ->required()
                            ->live()
                            ->disabled(fn (?Article $record): bool => self::isRss($record)),

                        ...self::localizedFields(LangEnum::ARABIC),
                        ...self::localizedFields(LangEnum::ENGLISH),
                    ]),

                Section::make(__('dashboard.articles.cover'))
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('cover')
                            ->collection('cover')
                            ->label(__('dashboard.articles.cover'))
                            ->helperText(fn (?Article $record): ?string => self::isRss($record) ? __('dashboard.articles.cover_rss_hint') : null)
                            ->image(),
                    ]),

                Section::make(__('dashboard.articles.settings'))
                    ->schema([
                        TextInput::make('slug')
                            ->label(__('dashboard.articles.slug'))
                            ->helperText(__('dashboard.articles.slug_hint'))
                            ->required()
                            ->maxLength(255)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                            ->unique(ignoreRecord: true),
                        Select::make('article_category_id')
                            ->label(__('dashboard.articles.category'))
                            ->relationship('category', 'slug')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('name', app()->getLocale()))
                            ->preload()
                            ->required(),
                        Grid::make(2)->schema([
                            TextInput::make('reading_minutes')
                                ->label(__('dashboard.articles.reading_minutes'))
                                ->helperText(__('dashboard.articles.reading_minutes_hint'))
                                ->numeric()
                                ->integer()
                                ->minValue(1)
                                ->maxValue(240),
                            DateTimePicker::make('published_at')
                                ->label(__('dashboard.articles.published_at'))
                                ->default(now())
                                ->required(),
                        ]),
                        Grid::make(2)->schema([
                            Toggle::make('is_featured')
                                ->label(__('dashboard.articles.is_featured'))
                                ->default(false)
                                ->inline(false),
                            Toggle::make('is_active')
                                ->label(__('dashboard.articles.is_active'))
                                ->default(true)
                                ->onColor('success')
                                ->offColor('danger')
                                ->inline(false),
                        ]),
                    ]),
            ]);
    }

    /** Title, excerpt and body for one language, shown only while that language is selected. */
    private static function localizedFields(LangEnum $lang): array
    {
        $code = $lang->toString();
        $selected = fn (Get $get): bool => (int) $get('lang') === $lang->value;

        return [
            TextInput::make("title.{$code}")
                ->label(__("dashboard.articles.title_{$code}"))
                ->visible($selected)
                ->required($selected)
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function (?string $state, Get $get, Set $set, string $operation): void {
                    if ($operation === 'create' && blank($get('slug')) && filled($state)) {
                        $set('slug', Str::slug(Str::limit($state, 80, '')) ?: 'article-'.Str::lower(Str::random(6)));
                    }
                }),
            Textarea::make("excerpt.{$code}")
                ->label(__("dashboard.articles.excerpt_{$code}"))
                ->visible($selected)
                ->required($selected)
                ->rows(3)
                ->maxLength(500),
            MarkdownEditor::make("body.{$code}")
                ->label(__("dashboard.articles.body_{$code}"))
                ->visible(fn (Get $get, ?Article $record): bool => $selected($get) && ! self::isRss($record))
                ->required(fn (Get $get, ?Article $record): bool => $selected($get) && ! self::isRss($record))
                ->fileAttachmentsDisk('public')
                ->fileAttachmentsDirectory('articles/attachments'),
        ];
    }

    private static function isRss(?Article $record): bool
    {
        return $record !== null && (int) $record->source === ArticleSourceEnum::RSS->value;
    }
}
