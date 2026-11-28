<?php

namespace App\Models\WithdrawalRequest;

use App\Models\Admin\Admin;
use App\Models\BaseModel;
use App\Models\User\User;
use Bavix\Wallet\Models\Transaction;

/**
 * @property int $id
 * @property int $user_id
 * @property float $amount
 * @property array $bank_details_snapshot
 * @property string $status
 * @property int $processed_by
 * @property \DateTime $processed_at
 */
class WithdrawalRequest extends BaseModel
{
    protected bool $withGenerateCode = true;

    protected $codeName = 'code';

    protected $codeFormat = [
        'prefix' => '',
        'start' => 1,
        'digits' => 6,
        'end' => '#',
    ];

    protected $table = 'withdrawal_requests';

    public $translatable = [];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'bank_details_snapshot' => 'array',
            'processed_at' => 'datetime',
        ];
    }

    // Status constants
    const STATUS_PENDING = 1;

    const STATUS_APPROVED = 2;

    const STATUS_REJECTED = 3;

    /**
     * Get the user that owns the withdrawal request
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the admin who processed this request
     */
    public function processedBy()
    {
        return $this->belongsTo(Admin::class, 'processed_by');
    }

    /**
     * Get the reservations included in this withdrawal
     */
    /* public function reservations()
    {
        return $this->hasMany(Transaction::class, 'withdrawal_request_id');
    } */

    // Status helpers

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => __('dashboard.withdrawal_requests.status.pending'),
            self::STATUS_APPROVED => __('dashboard.withdrawal_requests.status.approved'),
            self::STATUS_REJECTED => __('dashboard.withdrawal_requests.status.rejected'),
            default => (string) $this->status,
        };
    }

    /**
     * Get status color for UI
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'warning',
            self::STATUS_APPROVED => 'info',
            self::STATUS_REJECTED => 'danger',
            default => 'gray',
        };
    }

    // Scopes

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
