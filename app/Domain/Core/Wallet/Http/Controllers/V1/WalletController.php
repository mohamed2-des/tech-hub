<?php

namespace App\Domain\Core\Wallet\Http\Controllers\V1;

use App\Domain\Core\Wallet\Http\Requests\V1\StoreWithdrawalRequest;
use App\Domain\Core\Wallet\Http\Resources\V1\TransactionResource;
use App\Http\Controllers\Controller;
use App\Domain\Core\Wallet\Services\V1\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class WalletController extends Controller
{

    public function __construct(private WalletService $walletService)
    {
    }

    public function history(Request $request){
        $user = Auth::user();
        
        try {
            // Get filter parameter (1=day, 2=week, 3=month), default is 2 (week)
            $filter = $request->query('filter', 0);
            
            $walletData = $this->walletService->getWalletHistory($user, $filter);
            
            return responseSuccess([
                'balance' => $walletData['balance'],
                'transactions' => TransactionResource::collection($walletData['transactions']),
            ], __('History retrieved successfully'));
            
        } catch (\Exception $e) {
            Log::error('Failed to retrieve wallet history', [
                'user_id' => $user->id,
                'filter' => $request->get('filter', 2),
                'error' => $e->getMessage()
            ]);
            return responseError(__('Failed to retrieve wallet history'));
        }
    }

    public function deposit(Request $request){
        $user = Auth::user();
        
        try {
            $this->walletService->deposit($user, (float) $request->amount);
            
            return responseSuccess([
                'new_balance' => $user->fresh()->balance / 100
            ], __('Deposit successful'));
            
        } catch (\Exception $e) {
            Log::error('Deposit failed', [
                'user_id' => $user->id,
                'amount' => $request->amount,   
                'error' => $e->getMessage()
            ]);
            return responseError(__('Failed to process deposit'));
        }
    }

    public function storeWithdrawalRequest(StoreWithdrawalRequest $request): JsonResponse
    {
        $user = Auth::user();

        try {
            $this->walletService->createWithdrawalRequest($user, $request->validated());

            return responseSuccess([], __('logic.withdrawal_submitted'));
        } catch (\RuntimeException $e) {
            return responseError($e->getMessage(), 422);
        } catch (\Exception $e) {
            Log::error('Withdrawal request failed', [
                'user_id' => $user?->id,
                'error' => $e->getMessage(),
            ]);

            return responseError(__('logic.withdrawal_failed'));
        }
    }
}
