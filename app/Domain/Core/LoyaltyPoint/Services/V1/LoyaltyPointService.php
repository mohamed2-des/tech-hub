<?php

namespace App\Domain\Core\LoyaltyPoint\Services\V1;

use App\Models\LoyaltyPoint\LoyaltyPointRepository;
use App\Models\LoyaltySetting\LoyaltySetting;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Collection;

class LoyaltyPointService
{
    public function __construct(
        protected LoyaltyPointRepository $repository
    ) {}

    // Basic CRUD methods
    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(int $id)
    {
        return $this->repository->find($id);
    }

    public function create(array $data)
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    // Business logic methods

    /**
     * Calculate points earned based on amount paid
     * Formula: (amount / amount_unit) * points_per_amount
     * 
     * Example: If settings are 1 point per 10 SAR, and user pays 100 SAR:
     * (100 / 10) * 1 = 10 points
     */
    public function calcPointsPerAmount(float $amount, LoyaltySetting $setting): int
    {
        if ($amount <= 0 || $setting->amount_unit <= 0) {
            return 0;
        }

        $points = ($amount / $setting->amount_unit) * $setting->points_per_amount;
        
        return (int) floor($points);
    }

    /**
     * Check if user has reached the required points threshold
     * Uses loyalty_points_balance for current cycle checking
     */
    public function checkPoints(User $user, int $pointsThreshold): bool
    {
        $totalPoints = $this->getUserTotalPoints($user);
        
        return $totalPoints >= $pointsThreshold;
    }

    /**
     * Calculate money to be added to wallet based on points
     * Formula: (points / points_unit) * monery_per_points
     * 
     * Example: If settings are 10 SAR per 100 points, and user has 100 points:
     * (100 / 100) * 10 = 10 SAR
     */
    public function calcMoney_per_points(int $points, LoyaltySetting $setting): float
    {
        if ($points <= 0 || $setting->points_unit <= 0) {
            return 0;
        }

        $money = ($points / $setting->points_unit) * $setting->monery_per_points;
        
        return round($money, 2);
    }

    /**
     * Get user's current cycle loyalty points balance
     * Uses the loyalty_points_balance column which tracks the current redemption cycle
     */
    public function getUserTotalPoints(User $user): int
    {
        // Refresh user to get latest balance
        $user->refresh();
        return (int) ($user->loyalty_points_balance ?? 0);
    }

    /**
     * Get user's historical total points (for display/reporting purposes)
     * Sum all earning points minus redemption points (in absolute value)
     */
    public function getUserHistoricalTotalPoints(User $user): int
    {
        return $this->repository->getUserHistoricalTotalPoints($user->id);
    }

    /**
     * Update user's loyalty points balance
     * Increments or decrements the balance by the given amount
     */
    public function updateUserPointsBalance(User $user, int $points): void
    {
        $user->increment('loyalty_points_balance', $points);
    }

    /**
     * Reset user's loyalty points balance to 0
     */
    public function resetPointsBalance(User $user): void
    {
        $user->update(['loyalty_points_balance' => 0]);
    }

    /**
     * Create a loyalty point earning record
     */
    public function createEarningRecord(User $user, $pointable, int $points, string $notes = null)
    {
        return $this->repository->createEarningRecord(
            $user->id,
            $pointable,
            $points,
            $notes
        );
    }

    /**
     * Create a loyalty point redemption record
     */
    public function createRedemptionRecord(User $user, int $points, string $notes = null, $pointable = null)
    {
        return $this->repository->createRedemptionRecord(
            $user->id,
            $points,
            $notes,
            $pointable
        );
    }

    /**
     * Get user's loyalty points balance and history
     * Returns balance and formatted history with order/reservation numbers
     */
    public function getUserLoyaltyPointsData(User $user): array
    {
        $balance = $this->getUserTotalPoints($user);
        
        $history = $this->repository->getUserPointsHistory($user->id)
            ->map(function ($point) {
                return $this->formatPointHistory($point);
            });
        
        return [
            'balance' => $balance,
            'history' => $history,
        ];
    }

    /**
     * Format a single loyalty point record for history display
     */
    private function formatPointHistory($point): array
    {
        $sourceNumber = null;
        
        // Get the source number from the pointable (Order, Reservation, etc.)
        if ($point->pointable) {
            // Try to get number or id
            $sourceNumber = $point->pointable->number ?? $point->pointable->id ?? null;
        }
        
        return [
            'points' => $point->points,
            'source_number' => $sourceNumber ? '#' . $sourceNumber : '-',
            'source_type' => $point->pointable_type ? class_basename($point->pointable_type) : '-',
            'created_at' => $point->created_at->format('Y M d'),
        ];
    }
}
