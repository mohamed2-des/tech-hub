<?php

namespace App\Domain\Core\Notifications\Services\V1;

use App\Enums\SystemNotification\NotificationEnum;
use App\Models\Provider\Provider;
use App\Models\Reservation\Reservation;
use App\Models\User\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

class NotificationService
{


    /**
     * Send notification to multiple users
     */
    public static function send(array $userIds, int|string|NotificationEnum $type, $data = [])
    {
        $typeValue = $type instanceof NotificationEnum ? $type->value : $type;

        $users = User::whereIn('id', $userIds)
            ->where('is_notify', 1)
            ->get();

        if ($users->isEmpty()) {
            return;
        }

        // Handle system type (from dashboard notifications)
        if ($typeValue === 'system') {
            $notificationData = [
                'title' => $data['title'] ?? ['en' => 'System Notification', 'ar' => 'إشعار نظام'],
                'body' => $data['body'] ?? ['en' => '', 'ar' => ''],
                'type' => 'system',
                'data' => $data['data'] ?? [],
            ];
            $imageUrl = self::resolveNotificationImageUrl($typeValue, $data);

            Notification::send($users, new SystemNotification(
                $notificationData['title'],
                $notificationData['body'],
                $notificationData['type'],
                $notificationData['data'],
                $imageUrl
            ));

            return;
        }

        $notificationData = self::getNotification($typeValue, $data);
        $imageUrl = self::resolveNotificationImageUrl($typeValue, $data);

        Notification::send($users, new SystemNotification(
            $notificationData['title'],
            $notificationData['body'],
            $notificationData['type'] ?? null,
            $notificationData['data'] ?? [],
            $imageUrl
        ));
    }



    /**
     * Send notification to provider based on type
     * Gets notification data from getNotification and sends both DB and push notifications
     */
    // public static function sendToProvider(int $providerId, int|NotificationEnum $type, $data = []): void
    // {
    //     // Get provider by ID
    //     $provider = Provider::find($providerId);
    //     if (! $provider) {
    //         return;
    //     }

    //     // Check if provider has notifications enabled
    //     if (! $provider->is_notify) {
    //         return;
    //     }

    //     // Convert NotificationEnum to int if needed
    //     $typeValue = $type instanceof NotificationEnum ? $type->value : $type;

    //     // Get notification data based on type
    //     // For payment timeout, use provider-specific notification
    //     $notificationData = match ($typeValue) {
    //         NotificationEnum::RESERVATION_PAYMENT_TIMEOUT->value => self::getReservationPaymentTimeoutProviderNotification($data),
    //         NotificationEnum::RESERVATION_CONFIRM_START->value => self::getReservationCancelConfirmStartProviderNotification($data),
    //         NotificationEnum::NEW_INTERNAL_RESERVATION->value => self::getNewInternalReservationNotification($data),
    //         NotificationEnum::NEW_EXTERNAL_RESERVATION->value => self::getNewExternalReservationNotification($data),
    //         default => self::getNotification($typeValue, $data),
    //     };

    //     // Resolve image URL based on notification type and context
    //     $imageUrl = self::resolveNotificationImageUrl($typeValue, $data, $providerId);

    //     // Send notification using Laravel's notification system
    //     // SystemNotification handles both database and push notifications via its via() method
    //     $provider->notify(new SystemNotification(
    //         $notificationData['title'],
    //         $notificationData['body'],
    //         $notificationData['type'] ?? null,
    //         $notificationData['data'] ?? [],
    //         $imageUrl
    //     ));
    // }

    /**
     * Get notification based on type and send to user
     */
    public function getBasedOnTypeAndNotify(int|NotificationEnum $type, $user, $data = []): void
    {
        // Convert NotificationEnum to int if needed
        $typeValue = $type instanceof NotificationEnum ? $type->value : $type;
        $notificationData = self::getNotification($typeValue, $data);
        $imageUrl = self::resolveNotificationImageUrl($typeValue, $data, null, $user->id ?? null);
        self::notify(
            $notificationData['title'],
            $notificationData['body'],
            $user,
            $notificationData['type'] ?? null,
            $notificationData['data'] ?? [],
            $imageUrl
        );
    }

    /**
     * Send notification to a single user or provider.
     * Uses lang column from user/providers to determine notification language (via SystemNotification).
     */
    public static function notify(array $title, array $body, User $user, int|string|null $type = null, $data = [], ?string $imageUrl = null): void
    {
        if (! $user->is_notify) {
            return;
        }

        // Resolve image URL if not provided
        if ($imageUrl === null) {
            $imageUrl = self::resolveNotificationImageUrl($type ?? 'system', $data, null, $user->id ?? null);
        }

        $user->notify(new SystemNotification($title, $body, $type, $data, $imageUrl));
    }

    // /**
    //  * Send notification to a single provider
    //  */
    // public static function notifyProvider(array $title, array $body, Provider $provider, int|string|null $type = null, $data = [], ?string $imageUrl = null): void
    // {
    //     self::notify($title, $body, $provider, $type, $data, $imageUrl);
    // }

    private static function resolveNotificationImageUrl(int|string $type, array $data = [], ?int $providerId = null, ?int $userId = null): ?string
    {
        // System type (from dashboard notifications) - use app logo
        if ($type === 'system') {
            return asset('images/color-logo.png');
        }
        return null;
    }

    /**
     * Get notification data based on type
     */
    private static function getNotification(int $type, $data = []): array
    {
        return match ($type) {
            NotificationEnum::NEW_RESERVATION->value => self::getNewReservationNotification($data),
            default => throw new \InvalidArgumentException("Invalid notification type: {$type}"),
        };
    }



    private static function getReservationStartedNotification($data = []): array
    {
        return [
            'title' => [
                'en' => 'Reservation Started',
                'ar' => 'بدأ الحجز',
            ],
            'body' => [
                'en' => 'Your reservation has started.',
                'ar' => 'لقد بدأ حجزك.',
            ],
            'type' => 'reservations',
            'data' => $data,
        ];
    }

    /**
     * Get cancel confirm start notification for user
     */
    public static function getReservationCancelConfirmStartNotification($data = []): array
    {
        return [
            'title' => [
                'en' => 'Reservation Cancelled',
                'ar' => 'تم إلغاء الحجز',
            ],
            'body' => [
                'en' => 'Your reservation has been cancelled because the provider did not start the reservation within the allowed time.',
                'ar' => 'تم إلغاء حجزك لأن مقدم الخدمة لم يقم ببدء الحجز خلال المدة المسموحة.',
            ],
            'type' => 'reservations',
            'data' => $data,
        ];
    }


    private static function getNewReservationNotification($data = []): array
    {
        return [
            'title' => [
                'en' => 'There is a new reservation request',
                'ar' => 'هناك طلب حجز جديد',
            ],
            'body' => [
                'en' => 'A new reservation request has been created. Please check the details.',
                'ar' => 'تم إستقبال طلب حجز جديد. يرجى التحقق من التفاصيل.',
            ],
            'type' => 'reservations',
            'data' => $data,
        ];
    }

    private static function getReservationAcceptedNotification($data): array
    {
        return [
            'title' => [
                'en' => 'Reservation Accepted',
                'ar' => 'تم قبول الحجز',
            ],
            'body' => [
                'en' => 'Your reservation has been accepted. Please check your reservations for more information.',
                'ar' => 'تم قبول حجزك. يرجى التحقق من حجوزاتك لمزيد من المعلومات.',
            ],
            'type' => 'reservations',
            'data' => $data,
        ];
    }

    private static function getReservationRejectedNotification($data): array
    {
        return [
            'title' => [
                'en' => 'Reservation Rejected',
                'ar' => 'تم رفض الحجز',
            ],
            'body' => [
                'en' => 'Your reservation has been rejected. Please check your reservations for more information.',
                'ar' => 'تم رفض حجزك. يرجى التحقق من حجوزاتك لمزيد من المعلومات.',
            ],
            'type' => 'reservations',
            'data' => $data,
        ];
    }



    private static function getNewMessageNotification($data = []): array
    {
        return [
            'title' => [
                'en' => 'New Message Received',
                'ar' => 'تم استلام رسالة جديدة',
            ],
            'body' => [
                'en' => 'You have received a new message.',
                'ar' => 'لقد تلقيت رسالة جديدة. ',
            ],
            'type' => 'chat',
            'data' => $data,
        ];
    }

  private static function getReservationPaidNotification($data = []): array
    {
        return [
            'title' => [
                'en' => 'Reservation Paid',
                'ar' => 'تم الدفع للحجز',
            ],
            'body' => [
                'en' => 'Your reservation has been paid. Please check your reservations for more information.',
                'ar' => 'تم الدفع للحجز. يرجى التحقق من حجوزاتك لمزيد من المعلومات.',
            ],
            'type' => 'reservations',
            'data' => $data,
        ];
    }


    private static function getNewCouponNotification($data = []): array
    {
        return [
            'title' => [
                'en' => 'New Discount Code',
                'ar' => 'كود خصم جديد',
            ],
            'body' => [
                'en' => 'check this new discont',
                'ar' => 'اضغط لعرض تفاصيل الكوبون',
            ],
            'type' => 'new_coupon',
            'data' => $data,
        ];
    }
}
