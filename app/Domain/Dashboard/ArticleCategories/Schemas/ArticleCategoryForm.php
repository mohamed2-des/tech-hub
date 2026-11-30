<?php

namespace App\Domain\Dashboard\ArticleCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ArticleCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name.ar')
                                ->label(__('dashboard.article_categories.name_ar'))
                                ->required()
                                ->maxLength(100),
                            TextInput::make('name.en')
                                ->label(__('dashboard.article_categories.name_en'))
                                ->required()
                                ->maxLength(100),
                        ]),
                        Grid::make(3)->schema([
                            TextInput::make('slug')
                                ->label(__('dashboard.article_categories.slug'))
                                ->required()
                                ->maxLength(100)
                                ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                                ->unique(ignoreRecord: true),
                            TextInput::make('order')
                                ->label(__('dashboard.article_categories.order'))
                                ->numeric()
                                ->integer()
                                ->default(0)
                                ->required(),
                            Toggle::make('is_active')
                                ->label(__('dashboard.article_categories.is_active'))
                                ->default(true)
                                ->inline(false),
                        ]),
                    ]),
            ]);
    }
}
