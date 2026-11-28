<?php

namespace App\Domain\Dashboard\LoyaltyPoints\Schemas;

use App\Domain\Dashboard\Users\UserResource;
use App\Models\LoyaltyPoint\LoyaltyPoint;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;

class LoyaltyPointInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.loyalty_point.points_info'))
                    ->schema([
                        TextEntry::make('user.name')
                            ->label(__('dashboard.loyalty_point.user'))
                            ->url(fn ($record) => $record->user ? UserResource::getUrl('view', ['record' => $record->user->id]) : null)
                            ->openUrlInNewTab()
                            ->color('primary')
                            ->icon('heroicon-o-arrow-top-right-on-square'),
                        
                        TextEntry::make('pointable_id')
                            ->label(__('dashboard.loyalty_point.order_number'))
                            ->formatStateUsing(function ($state, $record) {
                                if ($record->pointable) {
                                    return '#' . $record->pointable->id;
                                }
                                return '-';
                            })
                            ->color('primary')
                            ->icon('heroicon-o-shopping-cart'),
                        
                        TextEntry::make('points')
                            ->label(__('dashboard.loyalty_point.points'))
                            ->formatStateUsing(function ($state, $record) {
                                if ($record->type === LoyaltyPoint::TYPE_REDEMPTION) {
                                    return '-' . abs($state);
                                }
                                return '+' . abs($state);
                            })
                            ->color(fn ($record) => $record->type === LoyaltyPoint::TYPE_REDEMPTION ? 'danger' : 'success')
                            ->weight('bold')
                            ->size('lg'),
                        
                        TextEntry::make('type')
                            ->label(__('dashboard.loyalty_point.type'))
                            ->formatStateUsing(fn ($state) => match($state) {
                                LoyaltyPoint::TYPE_EARNING => __('dashboard.loyalty_point.type_earning_short'),
                                LoyaltyPoint::TYPE_REDEMPTION => __('dashboard.loyalty_point.type_redemption_short'),
                                default => __('dashboard.loyalty_point.type_unknown')
                            })
                            ->badge()
                            ->color(fn ($state) => match($state) {
                                LoyaltyPoint::TYPE_EARNING => 'success',
                                LoyaltyPoint::TYPE_REDEMPTION => 'danger',
                                default => 'gray'
                            })
                            ->size('lg'),
                        
                        TextEntry::make('redeemed_status')
                            ->label(__('dashboard.loyalty_point.redeemed_status'))
                            ->getStateUsing(function ($record) {
                                // For redemption records (type 2), show all earning records that were redeemed
                                if ($record->type === LoyaltyPoint::TYPE_REDEMPTION) {
                                    $earnings = $record->redeemedEarnings;
                                    if ($earnings->isNotEmpty()) {
                                        $details = $earnings->map(function ($earning) {
                                            return __('dashboard.loyalty_point.earning_record', [
                                                'id' => $earning->id,
                                                'points' => $earning->pivot->points_redeemed
                                            ]);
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
                                            return __('dashboard.loyalty_point.partially_redeemed') . ' (' . 
                                                   __('dashboard.loyalty_point.remaining_points', ['points' => $remaining]) . ')';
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
                            ->visible(function ($record) {
                                if ($record->type === LoyaltyPoint::TYPE_REDEMPTION) {
                                    return $record->redeemedEarnings()->exists();
                                }
                                if ($record->type === LoyaltyPoint::TYPE_EARNING) {
                                    $totalRedeemed = DB::table('loyalty_point_redemptions')
                                        ->where('earning_id', $record->id)
                                        ->sum('points_redeemed');
                                    return $totalRedeemed > 0;
                                }
                                return false;
                            })
                            ->columnSpanFull(),
                        
                        TextEntry::make('notes')
                            ->label(__('dashboard.loyalty_point.notes'))
                            ->placeholder(__('dashboard.loyalty_point.no_notes'))
                            ->columnSpanFull(),
                        
                        TextEntry::make('created_at')
                            ->label(__('dashboard.loyalty_point.created_at'))
                            ->dateTime('d/m/Y H:i')
                            ->since()
                            ->badge()
                            ->color('gray'),
                        
                        TextEntry::make('updated_at')
                            ->label(__('dashboard.loyalty_point.updated_at'))
                            ->dateTime('d/m/Y H:i')
                            ->since()
                            ->badge()
                            ->color('gray'),
                    ])
                    ->columns(2),
            ]);
    }
}
