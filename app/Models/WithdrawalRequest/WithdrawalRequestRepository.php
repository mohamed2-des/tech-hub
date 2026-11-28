<?php

namespace App\Models\WithdrawalRequest;

interface WithdrawalRequestRepository
{
    public function find(int $id): ?WithdrawalRequest;

    public function create(array $data): WithdrawalRequest;

    public function update(WithdrawalRequest $withdrawalRequest, array $data): WithdrawalRequest;

    public function delete(WithdrawalRequest $withdrawalRequest): bool;

    public function getForUser(int $userId, ?string $status = null);

    public function hasPendingRequest(int $userId): bool;

    public function approve(WithdrawalRequest $withdrawalRequest, int $adminId, ?string $transactionRef = null): WithdrawalRequest;

    public function reject(WithdrawalRequest $withdrawalRequest, int $adminId, ?string $note = null): WithdrawalRequest;
}
