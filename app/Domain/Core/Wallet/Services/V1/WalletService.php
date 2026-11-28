<?php

namespace App\Domain\Core\Wallet\Services\V1;

use App\Domain\Core\Notifications\Services\V1\AdminNotificationService;
use App\Domain\Dashboard\WithdrawalRequests\WithdrawalRequestResource;
use App\Models\User\User;
use App\Models\User\UserRepository;
use App\Models\WithdrawalRequest\WithdrawalRequest;
use App\Models\WithdrawalRequest\WithdrawalRequestRepository;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\Authenticatable;

class WalletService
{
    public function __construct(
        protected UserRepository $userRepository,
        protected WithdrawalRequestRepository $withdrawalRequestRepository,
    ) {}

       public function getWalletHistory($user, int $filter = 2): array
    {
            // Determine the start date based on filter
        $startDate = $this->getStartDateByFilter($filter);
        
        $transactions = $this->userRepository->getUserTransactions($user, $startDate);
        
        $balance = $this->userRepository->getUserBalance($user);
        
        return [
            'balance' => $balance,
            'transactions' => $transactions,
        ];
    }
    
   
    public function deposit($user, float $amount): bool
    {
        $this->userRepository->depositToUserWallet($user, $amount, [
            'number' => random_int(100000, 999999),
            'type' => 'balance_charge',
        ]);

        return true;
    }

    /**
     * @param  array{bank_name: string, account_holder_name: string, iban: string, account_number: string}  $validated
     */
    public function createWithdrawalRequest(Authenticatable $user, array $validated): WithdrawalRequest
    {
        if ($this->withdrawalRequestRepository->hasPendingRequest((int) $user->getAuthIdentifier())) {
            throw new \RuntimeException(__('logic.withdrawal_pending_exists'));
        }

        $balance = $this->userRepository->getUserBalance($user);

        if ($balance <= 0) {
            throw new \RuntimeException(__('logic.insufficient_wallet_balance'));
        }

        $withdrawal = $this->withdrawalRequestRepository->create([
            'user_id' => $user->getAuthIdentifier(),
            'amount' => $balance,
            'bank_details_snapshot' => [
                'bank_name' => $validated['bank_name'],
                'account_holder_name' => $validated['account_holder_name'],
                'iban' => $validated['iban'],
                'account_number' => $validated['account_number'],
            ],
            'status' => WithdrawalRequest::STATUS_PENDING,
        ]);

        $userAttribution = $this->attributionForUser($user);

        AdminNotificationService::notify(
            title: __('dashboard.withdrawal_requests.admin_new_title'),
            body: __('dashboard.withdrawal_requests.admin_new_body', [
                'code' => $withdrawal->code,
                'amount' => number_format((float) $withdrawal->amount, 2),
                'user' => $userAttribution,
            ]),
            actionUrl: WithdrawalRequestResource::getUrl('view', ['record' => $withdrawal]),
            actionLabel: __('dashboard.withdrawal_requests.admin_new_action'),
            model: WithdrawalRequest::class,
        );

        return $withdrawal;
    }

    private function attributionForUser(Authenticatable $user): string
    {
        if ($user instanceof User) {
            return (string) ($user->name ?? $user->phone ?? $user->id);
        }

        return (string) $user->getAuthIdentifier();
    }

     private function getStartDateByFilter(int $filter): ?\DateTime
    {
        return match($filter) {
            0 => null, // All
            1 => Carbon::today(), // Day
            2 => Carbon::now()->startOfWeek(), // Week (default)
            3 => Carbon::now()->startOfMonth(), // Month
            default => Carbon::now()->startOfWeek(),
        };
    }
}
