<?php

namespace App\Domain\Dashboard\Notifications\Schemas;

use App\Enums\User\RoleEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NotificationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('تفاصيل الإشعار')
                    ->schema([
                        TextEntry::make('title')
                            ->label('العنوان')
                            ->columnSpanFull(),

                        TextEntry::make('body')
                            ->label('المحتوى')
                            ->html()
                            ->columnSpanFull(),

                        TextEntry::make('type')
                            ->label('نوع المستخدمين')
                            ->formatStateUsing(fn ($state) => match ($state) {
                                RoleEnum::ADMIN->value => 'المسؤولين',
                                RoleEnum::CLIENT->value => 'العملاء',
                                default => 'غير معروف'
                            })
                            ->badge()
                            ->color(fn ($state) => match ($state) {
                                RoleEnum::ADMIN->value => 'danger',
                                RoleEnum::CLIENT->value => 'success',
                                default => 'gray'
                            }),

                        TextEntry::make('action_url')
                            ->label('رابط الإجراء')
                            ->url(fn ($state) => $state)
                            ->openUrlInNewTab()
                            ->visible(fn ($state) => ! empty($state)),

                        TextEntry::make('users_count')
                            ->label('عدد المستلمين')
                            ->state(fn ($record) => $record->users()->count()),

                        TextEntry::make('created_at')
                            ->label('تاريخ الإنشاء')
                            ->dateTime('Y-m-d H:i'),
                    ])
                    ->columns(2),
            ]);
    }
}
