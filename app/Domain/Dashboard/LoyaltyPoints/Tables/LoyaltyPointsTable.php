<?php

namespace App\Domain\Dashboard\LoyaltyPoints\Tables;

use App\Domain\Dashboard\Users\UserResource;
use App\Models\LoyaltyPoint\LoyaltyPoint;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class LoyaltyPointsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(__('dashboard.loyalty_point.id'))
                    ->sortable()
                    ->searchable(),

                TextColumn::make('user.name')
                    ->label(__('dashboard.loyalty_point.user'))
                    ->url(fn ($record) => $record->user ? UserResource::getUrl('view', ['record' => $record->user->id]) : null)
                    ->openUrlInNewTab()
                    ->color('primary')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->searchable(['name', ])
                    ->sortable(),

                TextColumn::make('pointable_id')
                    ->label(__('dashboard.loyalty_point.order_number'))
                    ->formatStateUsing(function ($state, $record) {
                        if ($record->pointable) {
                            return '#' . $record->pointable->id;
                        }

                        // For redemption records, get from first redeemed earning
                        if ($record->type === LoyaltyPoint::TYPE_REDEMPTION) {
                            $firstEarning = $record->redeemedEarnings()->first();
                            if ($firstEarning && $firstEarning->pointable) {
                                return '#' . $firstEarning->pointable->id;
                            }
                        }

                        return '-';
                    })
                    ->color('primary')
                    ->icon('heroicon-o-shopping-cart')
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHasMorph('pointable', '*', function ($q) use ($search) {
                            $q->where('id', 'like', "%{$search}%");
                        });
                    })
                    ->sortable(false),

                TextColumn::make('points')
                    ->label(__('dashboard.loyalty_point.points'))
                    ->formatStateUsing(function ($state, $record) {
                        if ($record->type === LoyaltyPoint::TYPE_REDEMPTION) {
                            return '-' . abs($state);
                        }
                        return '+' . abs($state);
                    })
                    ->color(fn ($record) => $record->type === LoyaltyPoint::TYPE_REDEMPTION ? 'danger' : 'success')
                    ->weight('bold')
                    ->sortable(),

                BadgeColumn::make('type')
                    ->label(__('dashboard.loyalty_point.type'))
                    ->formatStateUsing(fn ($state) => match($state) {
                        LoyaltyPoint::TYPE_EARNING => __('dashboard.loyalty_point.type_earning_short'),
                        LoyaltyPoint::TYPE_REDEMPTION => __('dashboard.loyalty_point.type_redemption_short'),
                        default => __('dashboard.loyalty_point.type_unknown')
                    })
                    ->colors([
                        'success' => LoyaltyPoint::TYPE_EARNING,
                        'danger' => LoyaltyPoint::TYPE_REDEMPTION,
                    ])
                    ->sortable(),

                TextColumn::make('redeemed_status')
                    ->label(__('dashboard.loyalty_point.earning_points_redeemed'))
                    ->getStateUsing(function ($record) {
                        // For redemption records (type 2), show all earning records that were redeemed
                        if ($record->type === LoyaltyPoint::TYPE_REDEMPTION) {
                            $earnings = $record->redeemedEarnings;
                            if ($earnings->isNotEmpty()) {
                                $details = $earnings->map(function ($earning) {
                                    return "#{$earning->id} (+{$earning->pivot->points_redeemed})";
                                })->join(', ');
                                return $details;
                            }
                            return '-';
                        }

                        // For earning records (type 1), calculate total redeemed points
                        if ($record->type === LoyaltyPoint::TYPE_EARNING) {
                            $totalRedeemed = DB::table('loyalty_point_redemptions')
                                ->where('earning_id', $record->id)
                                ->sum('points_redeemed');

                            if ($totalRedeemed > 0) {
                                if ($totalRedeemed >= $record->points) {
                                    return __('dashboard.loyalty_point.fully_redeemed');
                                } else {
                                    $remaining = $record->points - $totalRedeemed;
                                    return __('dashboard.loyalty_point.partially_redeemed') . " ({$remaining} " . __('dashboard.loyalty_point.remaining') . ")";
                                }
                            }
                        }

                        return '-';
                    })
                    ->badge(function ($record) {
                        if ($record->type === LoyaltyPoint::TYPE_EARNING) {
                            $totalRedeemed = DB::table('loyalty_point_redemptions')
                                ->where('earning_id', $record->id)
                                ->sum('points_redeemed');

                            return $totalRedeemed > 0 && $totalRedeemed >= $record->points;
                        }
                        return false;
                    })
                    ->color(function ($record) {
                        if ($record->type === LoyaltyPoint::TYPE_EARNING) {
                            $totalRedeemed = DB::table('loyalty_point_redemptions')
                                ->where('earning_id', $record->id)
                                ->sum('points_redeemed');

                            return ($totalRedeemed > 0 && $totalRedeemed >= $record->points) ? 'success' : null;
                        }
                        return null;
                    })
                    ->toggleable(),

                TextColumn::make('notes')
                    ->label(__('dashboard.loyalty_point.notes'))
                    ->limit(50)
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label(__('dashboard.loyalty_point.created_at'))
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('user_id')
                    ->label(__('dashboard.loyalty_point.filter_user'))
                    ->relationship('user', 'name', function (Builder $query) {
                        return $query->whereNotNull('name');
                    })
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
                    ->searchable()
                    ->preload(),

                SelectFilter::make('type')
                    ->label(__('dashboard.loyalty_point.filter_type'))
                    ->options([
                        LoyaltyPoint::TYPE_EARNING => __('dashboard.loyalty_point.type_earning'),
                        LoyaltyPoint::TYPE_REDEMPTION => __('dashboard.loyalty_point.type_redemption'),
                    ]),

                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from')
                            ->label(__('dashboard.loyalty_point.date_from'))
                            ->native(false),
                        DatePicker::make('created_until')
                            ->label(__('dashboard.loyalty_point.date_to'))
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['created_from'] ?? null) {
                            $indicators[] = __('dashboard.loyalty_point.from') . ': ' . \Carbon\Carbon::parse($data['created_from'])->format('d/m/Y');
                        }
                        if ($data['created_until'] ?? null) {
                            $indicators[] = __('dashboard.loyalty_point.to') . ': ' . \Carbon\Carbon::parse($data['created_until'])->format('d/m/Y');
                        }
                        return $indicators;
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make()
                    ->visible(fn ($record) => $record->type === LoyaltyPoint::TYPE_EARNING),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
