<?php

namespace App\Domain\Dashboard\FAQs\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;

class FaqInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.faq.basic_info'))
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('question_ar')
                                    ->label(__('dashboard.faq.question_ar'))
                                    ->size('lg')
                                    ->state(fn ($record) => $record->getTranslation('question', 'ar') ?? '')
                                    ->weight('bold'),

                                TextEntry::make('question_en')
                                    ->label(__('dashboard.faq.question_en'))
                                    ->size('lg')
                                    ->state(fn ($record) => $record->getTranslation('question', 'en') ?? '')
                                    ->weight('bold'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextEntry::make('answer_ar')
                                    ->label(__('dashboard.faq.answer_ar'))
                                    ->state(fn ($record) => $record->getTranslation('answer', 'ar') ?? '')
                                    ->columnSpanFull(),

                                TextEntry::make('answer_en')
                                    ->label(__('dashboard.faq.answer_en'))
                                    ->state(fn ($record) => $record->getTranslation('answer', 'en') ?? '')
                                    ->columnSpanFull(),
                            ]),

                        TextEntry::make('order')
                            ->label(__('dashboard.faq.order'))
                            ->badge()
                            ->color('info'),

                        IconEntry::make('is_active')
                            ->label(__('dashboard.faq.is_active'))
                            ->boolean()
                            ->trueIcon('heroicon-o-check-circle')
                            ->falseIcon('heroicon-o-x-circle')
                            ->trueColor('success')
                            ->falseColor('danger'),
                    ])
                    ->columns(2),
            ]);
    }
}

