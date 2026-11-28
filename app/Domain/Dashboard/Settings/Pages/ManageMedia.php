<?php

namespace App\Domain\Dashboard\Settings\Pages;

use App\Settings\MediaSettings;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
class ManageMedia extends SettingsPage
{
    use HasPageShield;
    protected static string $settings = MediaSettings::class;

    protected static ?int $navigationSort = 1002;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.Social Media Links'))
                    ->description(__('dashboard.Manage your social media profile links'))
                    ->schema([
                        Grid::make()
                            ->schema([
                                TextInput::make('facebook')
                                    ->label(__('dashboard.Facebook'))
                                    ->translateLabel()
                                    ->url()
                                    ->prefixIcon('heroicon-m-link')
                                    ->placeholder('https://www.facebook.com/yourpage')
                                    ->required(),
                                TextInput::make('instagram')
                                    ->label(__('dashboard.Instagram'))
                                    ->translateLabel()
                                    ->url()
                                    ->prefixIcon('heroicon-m-link')
                                    ->placeholder('https://www.instagram.com/yourpage')
                                    ->required(),
                                TextInput::make('twitter')
                                    ->label(__('dashboard.Twitter'))
                                    ->translateLabel()
                                    ->url()
                                    ->prefixIcon('heroicon-m-link')
                                    ->placeholder('https://www.twitter.com/yourpage')
                                    ->required(),
                                TextInput::make('linkedin')
                                    ->label(__('dashboard.LinkedIn'))
                                    ->translateLabel()
                                    ->url()
                                    ->prefixIcon('heroicon-m-link')
                                    ->placeholder('https://www.linkedin.com/company/yourpage')
                                    ->required(),
                                TextInput::make('youtube')
                                    ->label(__('dashboard.YouTube'))
                                    ->translateLabel()
                                    ->url()
                                    ->prefixIcon('heroicon-m-link')
                                    ->placeholder('https://www.youtube.com/yourchannel')
                                    ->required(),
                                TextInput::make('tiktok')
                                    ->label(__('dashboard.TikTok'))
                                    ->translateLabel()
                                    ->url()
                                    ->prefixIcon('heroicon-m-link')
                                    ->placeholder('https://www.tiktok.com/@yourpage')
                                    ->required(),
                                TextInput::make('pinterest')
                                    ->label(__('dashboard.Pinterest'))
                                    ->translateLabel()
                                    ->url()
                                    ->prefixIcon('heroicon-m-link')
                                    ->placeholder('https://www.pinterest.com/yourpage')
                                    ->required(),
                                TextInput::make('snapchat')
                                    ->label(__('dashboard.Snapchat'))
                                    ->translateLabel()
                                    ->url()
                                    ->prefixIcon('heroicon-m-link')
                                    ->placeholder('https://www.snapchat.com/add/yourpage')
                                    ->required(),
                            ])
                            ->columns([
                                'default' => 1,
                                'sm' => 1,
                                'md' => 2,
                                'lg' => 2,
                                'xl' => 2,
                                '2xl' => 2,
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.settings');
    }

    public function getTitle(): string|\Illuminate\Contracts\Support\Htmlable
    {
        return __('dashboard.Manage Media');
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.Manage Media');
    }
}

