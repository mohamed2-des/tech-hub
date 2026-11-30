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
    'reservation_create_alert:number' => 'Reservation created. You have :number minutes to pay before it is cancelled',
    'create_error' => 'An error occurred while creating the reservation',

    // Payment messages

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

    // Payment Methods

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

    // Chat messages

    // Payment messages

    // Web: articles & newsletter
    'article_source_manual' => 'Editorial team',
    'article_source_rss' => 'External source',
    'newsletter_subscribed' => 'You are subscribed. Your first issue arrives this week.',
    'rss_invalid_feed' => 'Could not read the feed: the URL does not return a valid RSS or Atom feed.',
    'rss_import_done' => 'Imported :count new article(s).',
    'rss_sync_success' => 'Succeeded',
    'rss_sync_failed' => 'Failed',
];
