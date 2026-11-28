<?php

namespace App\Domain\Dashboard\Settings\Pages;

use App\Settings\ContentSettings;
use Filament\Forms\Components\RichEditor;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
class ManageContent extends SettingsPage
{
    use HasPageShield;
    protected static string $settings = ContentSettings::class;
     
    protected static ?int $navigationSort = 1001;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make()
                    ->schema([
                        Section::make(__('dashboard.About Us'))
                            ->description(__('dashboard.Manage the about us page content in both languages'))
                            ->schema([
                                RichEditor::make('about_us_ar')
                                    ->label(__('dashboard.About Us (Arabic)'))
                                    ->translateLabel()
                                    ->toolbarButtons([
                                        'bold',
                                        'italic',
                                        'underline',
                                        'orderedList',
                                        'bulletList',
                                    ])
                                    ->required(),
                                RichEditor::make('about_us_en')
                                    ->label(__('dashboard.About Us (English)'))
                                    ->translateLabel()
                                    ->toolbarButtons([
                                        'bold',
                                        'italic',
                                        'underline',
                                        'orderedList',
                                        'bulletList',
                                    ])
                                    ->required(),
                            ])
                            ->columns(2)
                            ->columnSpanFull(),
                        Section::make(__('dashboard.Privacy Policy'))
                            ->description(__('dashboard.Manage the privacy policy page content in both languages'))
                            ->schema([
                                RichEditor::make('privacy_ar')
                                    ->label(__('dashboard.Privacy Policy (Arabic)'))
                                    ->translateLabel()
                                    ->toolbarButtons([
                                        'bold',
                                        'italic',
                                        'underline',
                                        'orderedList',
                                        'bulletList',
                                    ])
                                    ->required(),
                                RichEditor::make('privacy_en')
                                    ->label(__('dashboard.Privacy Policy (English)'))
                                    ->translateLabel()
                                    ->toolbarButtons([
                                        'bold',
                                        'italic',
                                        'underline',
                                        'orderedList',
                                        'bulletList',
                                    ])
                                    ->required(),
                            ])
                            ->columns(2)
                            ->columnSpanFull(),

                        Section::make(__('dashboard.Terms and Conditions'))
                            ->description(__('dashboard.Manage the terms and conditions page content in both languages'))
                            ->schema([
                                RichEditor::make('terms_ar')
                                    ->label(__('dashboard.Terms and Conditions (Arabic)'))
                                    ->translateLabel()
                                    ->toolbarButtons([
                                        'bold',
                                        'italic',
                                        'underline',
                                        'orderedList',
                                        'bulletList',
                                    ])
                                    ->required(),
                                RichEditor::make('terms_en')
                                    ->label(__('dashboard.Terms and Conditions (English)'))
                                    ->translateLabel()
                                    ->toolbarButtons([
                                        'bold',
                                        'italic',
                                        'underline',
                                        'orderedList',
                                        'bulletList',
                                    ])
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
        return __('dashboard.Manage Content');
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.Manage Content');
    }
}
