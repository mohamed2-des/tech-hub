<?php

namespace App\Domain\Dashboard\Onboardings\Schemas;

use App\Models\Onboarding\Onboarding;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OnboardingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.onboarding.basic_info'))
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title.ar')
                                    ->label(__('dashboard.onboarding.title_ar'))
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('title.en')
                                    ->label(__('dashboard.onboarding.title_en'))
                                    ->required()
                                    ->maxLength(255),
                            ]),
                        Grid::make(2)
                            ->schema([
                                Textarea::make('description.ar')
                                    ->label(__('dashboard.onboarding.description_ar'))
                                    ->required()
                                    ->maxLength(1000),
                                Textarea::make('description.en')
                                    ->label(__('dashboard.onboarding.description_en'))
                                    ->required()
                                    ->maxLength(1000),
                            ]),
                    ])->columnSpanFull(),

                Section::make(__('dashboard.onboarding.image_section'))
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('image')
                            ->collection('onboarding')
                            ->label(__('dashboard.onboarding.image'))
                            ->image()
                            ->required(),
                    ]),

                Section::make(__('dashboard.onboarding.settings'))
                    ->schema([
                        TextInput::make('order')
                            ->label(__('dashboard.onboarding.order'))
                            ->disabled()
                            ->numeric()
                            ->integer()
                            ->required()
                            ->dehydrated()
                            ->default(fn (): int => (int) (Onboarding::query()
                                ->where('type', Onboarding::TYPE_CLIENT)
                                ->max('order') ?? 0) + 1),

                        Toggle::make('is_active')
                            ->label(__('dashboard.onboarding.is_active'))
                            ->default(true)
                            ->onColor('success')
                            ->offColor('danger')
                            ->inline(false),

                        Select::make('type')
                            ->hidden()
                            ->disabled()
                            ->dehydrated()
                            ->default(Onboarding::TYPE_CLIENT)
                            ->label(__('dashboard.onboarding.type'))
                            ->options([
                                Onboarding::TYPE_CLIENT => __('dashboard.onboarding.client'),
                                Onboarding::TYPE_PROVIDER => __('dashboard.onboarding.provider'),
                            ])
                            ->required(),
                    ]),
            ]);
    }
}
