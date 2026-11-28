<?php

namespace App\Domain\Dashboard\Zone\Schemas;

use App\Rules\SinglePolygonRule;
use Dotswan\MapPicker\Fields\Map;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ZoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.zone.details'))
                    ->description(__('dashboard.zone.details_description'))
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        TextInput::make('name')
                            ->label(__('dashboard.zone.name'))
                            ->helperText(__('dashboard.zone.name_help'))
                            ->required()
                            ->maxLength(255)
                            ->placeholder(__('dashboard.zone.name'))
                            ->translateLabel(),
                        Toggle::make('is_active')
                            ->label(__('dashboard.zone.status'))
                            ->helperText(__('dashboard.zone.status_help'))
                            ->default(1)
                            ->inline(false),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make(__('dashboard.zone.map'))
                    ->description(__('dashboard.zone.map_description'))
                    ->icon('heroicon-o-map')
                    ->schema([
                        Map::make('points')
                        ->label(__('Polygon'))
                        ->required()
                        ->helperText(__('Draw exactly one polygon.'))
                        ->rules([new SinglePolygonRule()])
                        ->columnSpanFull()
                        ->defaultLocation(latitude: 24.7136, longitude: 46.6753)
                        ->zoom(8)
                        ->minZoom(2)
                        ->maxZoom(18)
                        ->tilesUrl('https://tile.openstreetmap.de/{z}/{x}/{y}.png')
                        ->detectRetina(true)
                        ->showMarker(false)
                        ->draggable(true)
                        // GeoMan drawing tools
                        ->geoMan(true)
                        ->geoManEditable(true)
                        ->geoManPosition('topleft')
                        ->drawPolygon(true)
                        ->drawPolyline(false)
                        ->drawCircle(false)
                        ->drawRectangle(false)
                        ->drawMarker(false)
                        ->drawText(false)
                        ->cutPolygon(true)
                        ->editPolygon(true)
                        ->deleteLayer(true)
                        ->setColor('#3388ff')
                        ->setFilledColor('#cad9ec')
                        ->snappable(true, 20),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}

