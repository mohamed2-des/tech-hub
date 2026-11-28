<?php

return [
    'success' => 'Operation completed successfully.',
    'create_success' => 'Created successfully.',
    'update_success' => 'Updated successfully.',
    'delete_success' => 'Deleted successfully.',
    'retrieve_success' => 'Retrieved successfully.',
    'check_success' => 'Checked successfully.',
    'check_failure' => 'Check failed.',
    'not_found'=> 'Not found',
    'expired'=>"Expired",
    'not_started'=>"Not available",
    'used_before'=>"Already used",
    'valid'=>'Valid for use',
    'wallet'=>'Wallet',
    'minute'=>'Minute',
    'account_check_delete_success'=>'Account deletion eligibility checked successfully.',
    'account_delete_success'=>'Account deleted successfully.',
    'account_cannot_delete_due_to_active_data'=>'Cannot delete account due to active data.',
    'cannot_delete_account_with_active_orders'=>'Cannot delete account due to active orders.',
    'logout_success'=>'Logged out successfully.',
    // Coupon validation messages
    'coupon.invalid_code' => 'Invalid coupon code',
    'coupon.unavailable' => 'Coupon not available for use',
    'coupon.user_limit_exceeded' => 'You have reached the maximum usage limit for this coupon',
    'reservation_create_alert:number' => 'Reservation created. You have :number minutes to pay before it is cancelled',
    'reservation_expired' => 'You have exceeded the maximum waiting time for payment',
    'reservation_not_expired' => 'Reservation is still valid',
    'reservation_not_found' => 'Reservation not found',
    'reservation_time_must_be_future' => 'For same-day reservations, the time must be at least one hour from now',
    'create_error' => 'An error occurred while creating the reservation',

    // Payment messages
    'payment_processed_successfully' => 'Payment processed successfully',
    'insufficient_wallet_balance' => 'Insufficient wallet balance',
    'reservation_payment_failed' => 'Payment failed, please try again',
    'reservation_not_in_payment_status' => 'Reservation is not in payment pending status',
    'reservation_not_in_payment_status_or_expired' => 'Reservation is not in payment pending status or has expired',

    // Status messages
    'status_updated' => 'Status updated',
    'status_updated_successfully' => 'Status updated successfully',
    'invalid_current_status' => 'Invalid current status',
    'invalid_status_transition' => 'Cannot transition to this status',
    'invalid_confirm_status' => 'Cannot confirm order in this status',

    // User and Authorization messages
    'unauthorized_action' => 'You are not authorized to perform this action',
    'user_not_found' => 'User not found',

    // Contact and Rating messages
    'contact_submitted_successfully' => 'Your message has been sent successfully',
    'rateUserd_successfully' => 'Rated successfully',
    'ratings_fetched_successfully' => 'Ratings fetched successfully',

    // Payment Methods
    'refunded' => 'Refunded',
    'pay_when_arrive' => 'Pay on arrival',
    'apple_pay' => 'Apple Pay',
    'master_card' => 'Credit Card',
    'visa' => 'Visa',

    // OTP messages
    'invalid_otp' => 'Invalid verification code',
    'otp_expired' => 'Verification code expired',

    // Auth messages
    'phone_check_success' => 'Phone number verified successfully',
    'login_success' => 'Logged in successfully',
    'register_success' => 'Registered successfully',

    // Location messages
    'location_update_success' => 'Location updated successfully',

    // Profile messages
    'profile_get_success' => 'Profile fetched successfully',
    'profile_update_success' => 'Profile updated successfully',

    // Coupon messages
    'coupon_applied_success' => 'Coupon applied successfully',
    'coupon_removed_success' => 'Coupon removed successfully',

    // Chat messages
    'chat_is_locked' => 'Chat is locked',
    'messages_retrieved_successfully' => 'Messages retrieved successfully',
    'message_sent_successfully' => 'Message sent successfully',

    // Payment messages
    'payment_initiated_success' => 'Payment initiated successfully',
];
