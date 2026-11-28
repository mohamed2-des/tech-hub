<?php

namespace App\Observers;

use App\Domain\Core\LoyaltyPoint\Services\V1\LoyaltyPointService;
use App\Models\LoyaltyPoint\LoyaltyPoint;
use App\Models\LoyaltyPoint\LoyaltyPointRepository;
use App\Models\LoyaltySetting\LoyaltySetting;
use App\Models\User\User;
use Illuminate\Support\Facades\DB;

class LoyaltyPointObserver
{
    public function __construct(
        protected LoyaltyPointService $loyaltyPointService,
        protected LoyaltyPointRepository $loyaltyPointRepository
    ) {}

    /**
     * Handle the LoyaltyPoint "created" event.
     */
    public function created(LoyaltyPoint $loyaltyPoint): void
    {
        // Get active loyalty setting
        $loyaltySetting = LoyaltySetting::getActive();
        
        if (!$loyaltySetting) {
            // Loyalty system is not active
            return;
        }

        // Get the user
        $user = $loyaltyPoint->user;
        
        if (!$user) {
            return;
        }
        
        // If this is an earning record, update the user's balance
        if ($loyaltyPoint->type === LoyaltyPoint::TYPE_EARNING) {
            $this->loyaltyPointService->updateUserPointsBalance($user, $loyaltyPoint->points);
        }
        
        // Refresh user to get updated balance
        $user->refresh();
        
        // Get user's current balance
        $totalPoints = $this->loyaltyPointService->getUserTotalPoints($user);
        
        // Check if user has reached the threshold
        if ($totalPoints >= $loyaltySetting->points_unit) {
            // Prevent infinite loop by checking if this is already a redemption
            if ($loyaltyPoint->type === LoyaltyPoint::TYPE_REDEMPTION) {
                return;
            }

            // Process redemption (only once per threshold, excess will be handled in processRedemption)
            $this->processRedemption($user, $loyaltySetting, $loyaltyPoint->pointable);
        }
    }

    /**
     * Process a single redemption
     */
    private function processRedemption(User $user, LoyaltySetting $setting, $pointable = null): void
    {
        DB::transaction(function () use ($user, $setting, $pointable) {
            // Refresh user to get latest balance
            $user->refresh();
            
            $pointsToRedeem = $setting->points_unit;
            $currentBalance = $user->loyalty_points_balance ?? 0;
            
            // If balance is less than threshold, skip redemption
            if ($currentBalance < $pointsToRedeem) {
                return;
            }
            
            // Calculate money to add to wallet
            $moneyAmount = $this->loyaltyPointService->calcMoney_per_points($pointsToRedeem, $setting);
            
            if ($moneyAmount <= 0) {
                return;
            }

            // Get unredeemed earning records for this user (via repository)
            $earningRecords = $this->loyaltyPointRepository->getUnredeemedEarningsForUser($user->id);
            
            $pointsSum = 0;
            $recordsToRedeem = [];
            
            // Collect records until we reach the threshold
            foreach ($earningRecords as $item) {
                $earningRecord = $item['record'];
                $availablePoints = $item['remaining_points'];
                $remainingPoints = $pointsToRedeem - $pointsSum;
                
                if ($remainingPoints <= 0) {
                    break;
                }
                
                $pointsFromThisRecord = min($availablePoints, $remainingPoints);
                
                $recordsToRedeem[] = [
                    'record' => $earningRecord,
                    'points' => $pointsFromThisRecord
                ];
                
                $pointsSum += $pointsFromThisRecord;
                
                if ($pointsSum >= $pointsToRedeem) {
                    break;
                }
            }
            
            // If we don't have enough points, skip redemption
            if ($pointsSum < $pointsToRedeem) {
                return;
            }

            // Add money to user's wallet (convert to hallahs by multiplying by 100)
            $user->deposit($moneyAmount * 100, [
                'type' => 'reward',
                'points_redeemed' => $pointsToRedeem,
                'description' => "Auto-redeemed: {$pointsToRedeem} points = {$moneyAmount} SAR"
            ]);

            // Create redemption record (via service)
            $redemptionRecord = $this->loyaltyPointService->createRedemptionRecord(
                $user,
                $pointsToRedeem,
                "تم استبدال {$pointsToRedeem} نقطة = {$moneyAmount} ريال",
                $pointable
            );

            // Link redemption to earning records (via repository)
            $this->loyaltyPointRepository->attachRedemptionToEarnings($redemptionRecord, $recordsToRedeem);

            // Calculate excess points (if balance was more than threshold)
            $excessPoints = $currentBalance - $pointsToRedeem;
            
            // Reset balance (via service)
            $this->loyaltyPointService->resetPointsBalance($user);
            
            // If there are excess points, create a new earning record to carry them to next cycle
            if ($excessPoints > 0) {
                $this->loyaltyPointService->createEarningRecord(
                    $user,
                    $pointable,
                    $excessPoints,
                    "نقاط اضافية محملة على الدورة القادمة"
                );
                // The observer will handle balance update and redemption check automatically
            }

            // Notify admin
            // $this->notifyAdmin($user, $pointsToRedeem, $moneyAmount);

            // Notify user
            // $this->notifyUser($user, $pointsToRedeem, $moneyAmount);
        });
    }

    /**
     * Notify admin about the redemption
     */
    private function notifyAdmin(User $user, int $points, float $money): void
    {
        $title = 'استبدال نقاط ولاء';
        $body = "المستخدم {$user->name} وصل إلى {$points} نقطة وحصل على {$money} ريال في محفظته";
        
        // SendAdminNotfication::dispatch($title, $body, [], 'database');
    }

    /**
     * Notify user about the redemption
     */
    private function notifyUser(User $user, int $points, float $money): void
    {
        // CustomNotification::create([
        //     'notifiable_id' => $user->id,
        //     'notifiable_type' => User::class,
        //     'title' => [
        //         'ar' => 'مبروك! تم استبدال نقاط الولاء',
        //         'en' => 'Congratulations! Loyalty Points Redeemed'
        //     ],
        //     'body' => [
        //         'ar' => "لقد حصلت على {$points} نقطة وتم إضافة {$money} ريال إلى محفظتك",
        //         'en' => "You've earned {$points} points and received {$money} SAR in your wallet"
        //     ],
        //     'metadata' => [
        //         'type' => 'loyalty-redemption',
        //         'points' => $points,
        //         'money' => $money,
        //     ],
        //     'is_read' => false,
        //]);
    }
}