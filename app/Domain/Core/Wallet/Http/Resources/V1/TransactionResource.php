<?php

namespace App\Domain\Core\Wallet\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'type' => $this->type,
            'amount' => $this->amount / 100,
            'created_at' => $this->formatCreatedAt(),
        ];

        // Localized description from transaction meta (type + deposit/withdraw)
        $data['description'] = $this->resolveDescription();

        return $data;
    }

    /**
     * Build a user-facing description from wallet transaction meta when possible.
     */
    private function resolveDescription(): string
    {
        $meta = $this->normalizeMeta($this->meta);

        if ($this->type === 'withdraw') {
            if (($meta['type'] ?? '') === 'withdrawal_accepted') {
                return __('dashboard.wallet.withdraw_withdrawal_accepted');
            }

            if (($meta['type'] ?? '') === 'admin_adjustment') {
                $amount = number_format((float) $this->amount / 100, 2);
                $suffix = ! empty($meta['note']) ? ' — '.(string) $meta['note'] : '';

                return __('dashboard.wallet.withdraw_admin_adjustment', [
                    'amount' => $amount,
                    'suffix' => $suffix,
                ]);
            }

            return __('dashboard.wallet.withdraw_description');
        }

        if (($meta['type'] ?? '') === 'admin_adjustment') {
            $amount = number_format((float) $this->amount / 100, 2);
            $suffix = ! empty($meta['note']) ? ' — '.(string) $meta['note'] : '';

            return __('dashboard.wallet.deposit_admin_adjustment', [
                'amount' => $amount,
                'suffix' => $suffix,
            ]);
        }

        if (($meta['type'] ?? '') === 'refund_purchase') {
            return __('dashboard.wallet.deposit_refund_purchase', [
                'code' => (string) ($meta['reservation_number'] ?? ''),
            ]);
        }

        if (($meta['type'] ?? '') === 'balance_charge') {
            return __('dashboard.wallet.deposit_balance_charge');
        }

        if (! empty($meta['description'])) {
            return (string) $meta['description'];
        }

        return __('dashboard.wallet.deposit_description');
    }

    /**
     * @return array<string, mixed>
     */
    private function normalizeMeta(mixed $meta): array
    {
        if (is_array($meta)) {
            return $meta;
        }

        if (is_string($meta) && $meta !== '') {
            $decoded = json_decode($meta, true);

            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    /**
     * Format created_at with AM/PM translated to Arabic
     */
    private function formatCreatedAt(): string
    {
        $formatted = $this->created_at->format('h:i A - d/m/Y');

        // Translate AM/PM to Arabic if locale is Arabic
        if (app()->getLocale() === 'ar') {
            $formatted = str_replace(['AM', 'PM'], ['ص', 'م'], $formatted);
        }

        return $formatted;
    }
}
