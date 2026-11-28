<?php

namespace App\Domain\Dashboard\Banners\Schemas;

use App\Models\Banner\Banner;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.banner.basic_info'))
                    ->columnSpanFull()
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label(__('dashboard.banner.name'))
                                    ->placeholder(__('dashboard.banner.name_placeholder'))
                                    ->maxLength(255),

                                Select::make('type')
                                    ->label(__('dashboard.banner.type'))
                                    ->options([
                                        Banner::TYPE_LINK => __('dashboard.banner.type_link'),
                                        Banner::TYPE_AUCTION => __('dashboard.banner.type_auction'),
                                    ])
                                    ->default(Banner::TYPE_LINK)
                                    ->required()
                                    ->native(false)
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $set): void {
                                        if ((int) $state === Banner::TYPE_LINK) {
                                            $set('action_id', null);
                                        } else {
                                            $set('link', null);
                                        }
                                    }),

                                Toggle::make('is_active')
                                    ->label(__('dashboard.banner.is_active'))
                                    ->default(true)
                                    ->onIcon('heroicon-m-check')
                                    ->offIcon('heroicon-m-x-mark')
                                    ->onColor('success')
                                    ->offColor('danger')
                                    ->inline(false),
                            ]),

                        TextInput::make('link')
                            ->label(__('dashboard.banner.link'))
                            ->url()
                            ->maxLength(255)
                            ->visible(fn (Get $get): bool => (int) $get('type') === Banner::TYPE_LINK)
                            ->required(fn (Get $get): bool => (int) $get('type') === Banner::TYPE_LINK),

                        Select::make('action_id')
                            ->label(__('dashboard.banner.auction'))
                            ->relationship('auction', 'name')
                            ->searchable()
                            ->preload()
                            ->visible(fn (Get $get): bool => (int) $get('type') === Banner::TYPE_AUCTION)
                            ->required(fn (Get $get): bool => (int) $get('type') === Banner::TYPE_AUCTION),
                    ]),

                Section::make(__('dashboard.banner.image_section'))
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('image')
                            ->collection('banner_image')
                            ->label(__('dashboard.banner.image'))
                            ->image()
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
