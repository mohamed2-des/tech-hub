<?php

namespace App\Domain\Dashboard\FAQs\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.faq.basic_info'))
                    ->columnSpanFull()
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('question.ar')
                                    ->label(__('dashboard.faq.question_ar'))
                                    ->required()
                                    ->maxLength(255),

                                TextInput::make('question.en')
                                    ->label(__('dashboard.faq.question_en'))
                                    ->required()
                                    ->maxLength(255),
                            ]),
                    ]),

                Section::make(__('dashboard.faq.answer_section'))
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Textarea::make('answer.ar')
                                    ->label(__('dashboard.faq.answer_ar'))
                                    ->required()
                                    ->rows(5)
                                    ->maxLength(2000),

                                Textarea::make('answer.en')
                                    ->label(__('dashboard.faq.answer_en'))
                                    ->required()
                                    ->rows(5)
                                    ->maxLength(2000),
                            ]),
                    ]),

                Section::make(__('dashboard.faq.settings'))
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('order')
                                    ->label(__('dashboard.faq.order'))
                                    ->numeric()
                                    ->default(0)
                                    ->required(),

                                Toggle::make('is_active')
                                    ->label(__('dashboard.faq.is_active'))
                                    ->default(true)
                                    ->onIcon('heroicon-m-check')
                                    ->offIcon('heroicon-m-x-mark')
                                    ->onColor('success')
                                    ->offColor('danger')
                                    ->inline(false),
                            ]),
                    ]),
            ]);
    }
}

