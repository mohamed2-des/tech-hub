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

    // Reader accounts (web)
    'auth_registered' => 'Your account is ready. We sent a confirmation link to your email.',
    'auth_logged_in' => 'Signed in.',
    'auth_logged_out' => 'Signed out.',
    'auth_invalid_credentials' => 'The email or password is incorrect.',
    'auth_account_suspended' => 'This account is suspended. Contact us if you think this is a mistake.',
    'auth_email_verified' => 'Your email is confirmed.',
    'auth_email_already_verified' => 'Your email is already confirmed.',
    'auth_verification_link_invalid' => 'This confirmation link is not valid.',
    'auth_verification_sent' => 'We sent a new confirmation link to your email.',
    'auth_email_not_verified' => 'Confirm your email first to do this.',
    'auth_reset_link_sent' => 'If this email is registered, you will receive a link to set a new password.',
    'auth_password_reset' => 'Your new password is set. Sign in with it.',
    'auth_reset_link_invalid' => 'This reset link is not valid or has expired. Request a new one.',
    'auth_google_code_invalid' => 'Your Google sign-in session expired. Try again.',
    'account_profile_updated' => 'Your account details are saved.',
    'account_interests_updated' => 'Your interests are saved.',
    'account_deleted' => 'Your account is deleted.',
    'account_wrong_password' => 'The password is incorrect.',
    'account_email_mismatch' => 'The email you typed does not match your account.',
    'mail_greeting' => 'Hello,',
    'mail_verify_subject' => 'Confirm your email on Tech Hub',
    'mail_verify_line' => 'Thanks for joining Tech Hub. Press the button to confirm your email.',
    'mail_verify_action' => 'Confirm email',
    'mail_verify_expiry' => 'This link expires in 24 hours.',
    'mail_reset_subject' => 'Set a new password on Tech Hub',
    'mail_reset_line' => 'We received a request to set a new password for your account.',
    'mail_reset_action' => 'Set a new password',
    'mail_reset_expiry' => 'This link expires in :count minutes.',
    'mail_ignore_line' => 'If you did not ask for this, ignore this email.',
    'mail_salutation' => "Thanks,
The Tech Hub team",
    'mail_send_failed' => 'We couldn’t send the email right now. Try again in a minute.',
    // Engagement & comments (web)
    'article_liked' => 'You liked this article.',
    'article_unliked' => 'Like removed.',
    'article_saved' => 'Saved to your library.',
    'article_unsaved' => 'Removed from your library.',
    'comment_created' => 'Your comment is published.',
    'comment_updated' => 'Your comment is updated.',
    'comment_deleted' => 'Your comment is deleted.',
    'comment_reply_to_reply' => 'You can’t reply to a reply. Reply to the original comment.',
    'comment_parent_mismatch' => 'The comment you’re replying to isn’t on this article.',
    'comment_not_found' => 'This comment doesn’t exist.',
    'comment_reported' => 'Thanks, we’ll review this comment.',
    'comment_already_reported' => 'You already reported this comment.',
    'comment_report_own' => 'You can’t report your own comment.',
    'report_reason_spam' => 'Spam or advertising',
    'report_reason_abuse' => 'Abuse or harassment',
    'report_reason_inappropriate' => 'Inappropriate content',
    'report_reason_misleading' => 'Misleading information',
    'report_reason_other' => 'Something else',
    'report_status_pending' => 'Awaiting review',
    'report_status_dismissed' => 'Report dismissed',
    'report_status_removed' => 'Comment removed',
    'admin_new_report_title' => 'New report on a comment',
    'admin_new_report_body' => ':reporter reported a comment by :author for: :reason',
    'admin_new_contact_title' => 'New contact message',
    'admin_new_contact_body' => ':name: :subject',
];
