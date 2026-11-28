<?php
namespace App\Models\LoyaltyPoint\Eloquent;

use App\Models\LoyaltyPoint\LoyaltyPoint;
use App\Models\LoyaltyPoint\LoyaltyPointRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentLoyaltyPointRepository extends EloquentBaseRepository implements LoyaltyPointRepository
{
    public function adminCreate($data)
    {
        return $this->model::create($data);
    }

    public function adminUpdate($model, $data)
    {
        $model->fill($data);
        $model->save();
        return $model;
    }

    public function adminDelete($model)
    {
        return $model->delete();
    }

    public function adminIndex()
    {
        return $this->all('created_at', request('order_by', 'desc'));
    }

    public function adminShow($id)
    {
        return $this->model::findOrFail($id);
    }

    public function adminUpdateMany($ids, $data)
    {
        return $this->model::whereIn('id', $ids)->update($data);
    }

    public function adminDeleteMany($ids)
    {
        return $this->model::whereIn('id', $ids)->delete();
    }
    
    /**
     * Get only earning points query
     */
    public function getEarnings()
    {
        return $this->model::where('type', LoyaltyPoint::TYPE_EARNING);
    }
    
    /**
     * Get only redemption points query
     */
    public function getRedemptions()
    {
        return $this->model::where('type', LoyaltyPoint::TYPE_REDEMPTION);
    }
    
    /**
     * Get points for a specific user query
     */
    public function getForUser(int $userId)
    {
        return $this->model::where('user_id', $userId);
    }
    
    /**
     * Get total redeemed points for an earning record
     */
    public function getTotalRedeemedPoints($earningId): int
    {
        return \DB::table('loyalty_point_redemptions')
            ->where('earning_id', $earningId)
            ->sum('points_redeemed') ?? 0;
    }
    
    /**
     * Get remaining points for an earning record
     */
    public function getRemainingPoints($earningId): int
    {
        $earning = $this->adminShow($earningId);
        $totalRedeemed = $this->getTotalRedeemedPoints($earningId);
        
        return max(0, $earning->points - $totalRedeemed);
    }
    
    /**
     * Check if an earning record is fully redeemed
     */
    public function isFullyRedeemed($earningId): bool
    {
        $earning = $this->adminShow($earningId);
        $totalRedeemed = $this->getTotalRedeemedPoints($earningId);
        
        return $totalRedeemed >= $earning->points;
    }
    
    /**
     * Get user's total earning points
     */
    public function getUserTotalEarningPoints(int $userId): int
    {
        return (int) $this->getForUser($userId)
            ->where('type', LoyaltyPoint::TYPE_EARNING)
            ->sum('points');
    }
    
    /**
     * Get user's total redemption points (absolute value)
     */
    public function getUserTotalRedemptionPoints(int $userId): int
    {
        return (int) abs($this->getForUser($userId)
            ->where('type', LoyaltyPoint::TYPE_REDEMPTION)
            ->sum('points'));
    }
    
    /**
     * Get user's historical total points (earning - redemption)
     */
    public function getUserHistoricalTotalPoints(int $userId): int
    {
        $earningPoints = $this->getUserTotalEarningPoints($userId);
        $redemptionPoints = $this->getUserTotalRedemptionPoints($userId);
        
        return $earningPoints - $redemptionPoints;
    }
    
    /**
     * Create a loyalty point earning record
     */
    public function createEarningRecord(int $userId, $pointable, int $points, ?string $notes = null)
    {
        $data = [
            'user_id' => $userId,
            'points' => abs($points), // Ensure positive value
            'type' => LoyaltyPoint::TYPE_EARNING,
            'notes' => $notes,
        ];

        // Link to pointable model if provided
        if ($pointable) {
            $data['pointable_type'] = get_class($pointable);
            $data['pointable_id'] = $pointable->id;
        } else {
            $data['pointable_type'] = null;
            $data['pointable_id'] = null;
        }

        return $this->model::create($data);
    }
    
    /**
     * Create a loyalty point redemption record
     */
    public function createRedemptionRecord(int $userId, int $points, ?string $notes = null, $pointable = null)
    {
        $data = [
            'user_id' => $userId,
            'points' => -abs($points), // Ensure negative value
            'type' => LoyaltyPoint::TYPE_REDEMPTION,
            'notes' => $notes,
        ];

        // Link to pointable model if provided
        if ($pointable) {
            $data['pointable_type'] = get_class($pointable);
            $data['pointable_id'] = $pointable->id;
        } else {
            $data['pointable_type'] = null;
            $data['pointable_id'] = null;
        }

        return $this->model::create($data);
    }
    
    /**
     * Get user's loyalty points history (earning records only)
     */
    public function getUserPointsHistory(int $userId)
    {
        return $this->getForUser($userId)
            ->where('type', LoyaltyPoint::TYPE_EARNING)
            ->with(['pointable'])
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    /**
     * Get unredeemed earning records for a user (for redemption processing)
     * Returns collection with remaining_points calculated for each record
     */
    public function getUnredeemedEarningsForUser(int $userId)
    {
        return $this->model::where('user_id', $userId)
            ->where('type', LoyaltyPoint::TYPE_EARNING)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($earningRecord) {
                // Calculate total redeemed points for this earning record
                $totalRedeemed = \DB::table('loyalty_point_redemptions')
                    ->where('earning_id', $earningRecord->id)
                    ->sum('points_redeemed');
                
                // Calculate remaining unredeemed points
                $remainingPoints = $earningRecord->points - ($totalRedeemed ?? 0);
                
                return [
                    'record' => $earningRecord,
                    'remaining_points' => max(0, $remainingPoints) // Ensure non-negative
                ];
            })
            ->filter(function ($item) {
                // Only keep records that have unredeemed points
                return $item['remaining_points'] > 0;
            })
            ->values();
    }
    
    /**
     * Attach redemption record to earning records with points_redeemed amounts
     * 
     * @param mixed $redemptionRecord The redemption LoyaltyPoint record
     * @param array $earningRecordsWithPoints Array of ['record' => LoyaltyPoint, 'points' => int]
     */
    public function attachRedemptionToEarnings($redemptionRecord, array $earningRecordsWithPoints): void
    {
        foreach ($earningRecordsWithPoints as $item) {
            $redemptionRecord->redeemedEarnings()->attach($item['record']->id, [
                'points_redeemed' => $item['points']
            ]);
        }
    }
}