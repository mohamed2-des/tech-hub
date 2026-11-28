<?php

namespace App\Models\WithdrawalRequest\Eloquent;

use App\Domain\Core\Notifications\Services\V1\WithdrawalRequestUserNotifier;
use App\Models\WithdrawalRequest\WithdrawalRequest;
use App\Models\WithdrawalRequest\WithdrawalRequestRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentWithdrawalRequestRepository implements WithdrawalRequestRepository
{
    public function __construct(protected WithdrawalRequest $model) {}

    public function find(int $id): ?WithdrawalRequest
    {
        return $this->model->find($id);
    }

    public function create(array $data): WithdrawalRequest
    {
        return $this->model->create($data);
    }

    public function update(WithdrawalRequest $withdrawalRequest, array $data): WithdrawalRequest
    {
        $withdrawalRequest->update($data);

        return $withdrawalRequest->fresh();
    }

    public function delete(WithdrawalRequest $withdrawalRequest): bool
    {
        return $withdrawalRequest->delete();
    }

    public function getForUser(int $userId, ?string $status = null)
    {
        $query = $this->model->forUser($userId)->with('user');

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getForUserPaginated(int $userId, int $perPage): LengthAwarePaginator
    {
        return $this->model->forUser($userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function hasPendingRequest(int $userId): bool
    {
        return $this->model->forUser($userId)
            ->pending()
            ->exists();
    }

    public function approve(WithdrawalRequest $withdrawalRequest, int $adminId, ?string $transactionRef = null): WithdrawalRequest
    {
        $withdrawalRequest->update([
            'status' => WithdrawalRequest::STATUS_APPROVED,
            'processed_at' => now(),
            'processed_by' => $adminId,
            'transaction_reference' => $transactionRef,
        ]);

        // Deduct the approved amount from the user's wallet
        $user = $withdrawalRequest->user;
        if ($user) {
            $user->withdraw((int) ($withdrawalRequest->amount * 100), [
                'type'=> 'withdrawal_accepted',
                'request_id' => $withdrawalRequest->id,
            ]);
        }

        $withdrawalRequest = $withdrawalRequest->fresh();
        WithdrawalRequestUserNotifier::notifyApproved($withdrawalRequest);

        return $withdrawalRequest;
    }

    public function reject(WithdrawalRequest $withdrawalRequest, int $adminId, ?string $note = null): WithdrawalRequest
    {
        $withdrawalRequest->update([
            'status' => WithdrawalRequest::STATUS_REJECTED,
            'processed_at' => now(),
            'processed_by' => $adminId,
            'admin_note' => $note,
        ]);

        // Refund the amount back to provider's wallet
        // REMOVED: Wallet deduction logic should happen at approval/payment time, or if we deduct at creation then refund here.
        // User said: "when accepted the wallet is get to decrement by this amount"
        // So we do NOT deduct at creation. Thus no refund needed here because we never took it.
        /*
        $provider = $withdrawalRequest->provider;
        $provider->deposit((int)($withdrawalRequest->amount * 100), [
            'description' => __('center.withdrawal.refund_rejected'),
            'withdrawal_request_id' => $withdrawalRequest->id,
        ]);
        */

        $withdrawalRequest = $withdrawalRequest->fresh();
        WithdrawalRequestUserNotifier::notifyRejected($withdrawalRequest);

        return $withdrawalRequest;
    }

  
}
