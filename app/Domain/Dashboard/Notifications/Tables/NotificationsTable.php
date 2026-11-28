<?php

namespace App\Domain\Dashboard\Notifications\Tables;

use App\Enums\User\RoleEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NotificationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('العنوان')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                TextColumn::make('type')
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

                TextColumn::make('users_count')
                    ->label('عدد المستلمين')
                    ->counts('users')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
