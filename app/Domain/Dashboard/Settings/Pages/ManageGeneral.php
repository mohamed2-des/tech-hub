<?php

namespace App\Domain\Dashboard\Settings\Pages;

use App\Settings\GeneralSettings;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
class ManageGeneral extends SettingsPage
{
    use HasPageShield;
    protected static string $settings = GeneralSettings::class;

    protected static ?int $navigationSort = 1001;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make()
                    ->schema([
                        Grid::make()
                            ->schema([
                                TextInput::make('otp_resend_duration')
                                    ->label(__('dashboard.Otp Resend Duration'))
                                    ->translateLabel()
                                    ->required(),
                                TextInput::make('app_percentage')
                                    ->label(__('dashboard.App Percentage'))
                                    ->translateLabel()
                                    ->required(),
                            ])
                            ->columns(2)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.settings');
    }
    public function getTitle(): string|\Illuminate\Contracts\Support\Htmlable{
        return __('dashboard.Manage General Settings');
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.Manage General Settings');
    }
}
