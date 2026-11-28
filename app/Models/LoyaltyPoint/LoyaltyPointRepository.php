<?php
namespace App\Models\LoyaltyPoint;

use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;

interface LoyaltyPointRepository extends BaseRepository
{
    public function adminIndex();
    public function adminShow($id);
    public function adminCreate($data);
    public function adminUpdate($model, $data);
    public function adminDelete($model);
    public function adminUpdateMany($ids, $data);
    public function adminDeleteMany($ids);
    
    // Query methods
    public function getEarnings();
    public function getRedemptions();
    public function getForUser(int $userId);
    
    // Calculation methods
    public function getTotalRedeemedPoints($earningId): int;
    public function getRemainingPoints($earningId): int;
    public function isFullyRedeemed($earningId): bool;
    
    // User points methods
    public function getUserTotalEarningPoints(int $userId): int;
    public function getUserTotalRedemptionPoints(int $userId): int;
    public function getUserHistoricalTotalPoints(int $userId): int;
    
    // Record creation methods
    public function createEarningRecord(int $userId, $pointable, int $points, ?string $notes = null);
    public function createRedemptionRecord(int $userId, int $points, ?string $notes = null, $pointable = null);
    
    // History methods
    public function getUserPointsHistory(int $userId);
    
    // Redemption methods (for Observer)
    public function getUnredeemedEarningsForUser(int $userId);
    public function attachRedemptionToEarnings($redemptionRecord, array $earningRecordsWithPoints): void;
}