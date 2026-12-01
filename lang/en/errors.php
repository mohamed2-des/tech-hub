<?php

return [



    // Payment validation
    'payment_method_required' => 'Payment method is required.',
    'payment_method_must_be_integer' => 'Payment method must be an integer.',
    'invalid_payment_method' => 'Invalid payment method.',
    'payment_method.required' => 'Payment method is required.',
    'payment_method.invalid' => 'Invalid payment method.',

    // Location validation
    'lat_required' => 'Latitude is required.',
    'lat_numeric' => 'Latitude must be numeric.',
    'lat.required' => 'Latitude is required.',
    'lat.numeric' => 'Latitude must be numeric.',
    'lat_field_must_be_string' => 'Latitude must be a string.',
    'lat_field_may_not_be_greater_than_50_characters' => 'Latitude may not exceed 50 characters.',
    'long_required' => 'Longitude is required.',
    'long_numeric' => 'Longitude must be numeric.',
    'long.required' => 'Longitude is required.',
    'long.numeric' => 'Longitude must be numeric.',
    'long_field_must_be_string' => 'Longitude must be a string.',
    'long_field_may_not_be_greater_than_50_characters' => 'Longitude may not exceed 50 characters.',
    'location_required' => 'Location is required.',
    'location_string' => 'Location must be a string.',
    'location_field_must_be_string' => 'Location must be a string.',
    'location_field_may_not_be_greater_than_500_characters' => 'Location may not exceed 500 characters.',

    // Cancel reason validation
    'cancel_reason_id.integer' => 'Cancel reason ID must be an integer.',
    'cancel_reason_id.exists' => 'Cancel reason not found.',


    // Contact Us validation
    'name_required' => 'Name is required.',
    'name_string' => 'Name must be a string.',
    'name_max' => 'Name may not exceed 255 characters.',
    'email_email' => 'Email must be valid.',
    'email_max' => 'Email may not exceed 255 characters.',
    'phone_string' => 'Phone must be a string.',
    'phone_max' => 'Phone may not exceed 20 characters.',
    'subject_string' => 'Subject must be a string.',
    'subject_max' => 'Subject may not exceed 255 characters.',
    'message_required' => 'Message is required.',
    'message_string' => 'Message must be a string.',
    'message_max' => 'Message may not exceed 1000 characters.',
    'message_must_be_string' => 'Message must be a string.',
    'message_too_long' => 'Message is too long.',

    // Rating validation
    'rated_user_id_required' => 'Rated user ID is required.',
    'rated_user_id_integer' => 'Rated user ID must be an integer.',
    'rated_user_id_exists' => 'User not found.',
    'type_required' => 'Type is required.',
    'type_in' => 'Invalid type.',
    'reservation_id_required' => 'Reservation ID is required.',
    'ratable_id_integer' => 'Ratable ID must be an integer.',
    'ratable_id_exists' => 'Item not found.',
    'rating_required' => 'Rating is required.',
    'rating_integer' => 'Rating must be an integer.',
    'rating_min' => 'Minimum rating is 1.',
    'rating_max' => 'Maximum rating is 5.',
    'comment_string' => 'Comment must be a string.',
    'comment_max' => 'Comment may not exceed 1000 characters.',

    // Coupon validation
    'coupon_code_required' => 'Coupon code is required.',
    'order_id_must_be_integer' => 'Order ID must be an integer.',

    // Chat validation
    'chat_id_required' => 'Chat ID is required.',
    'chat_id_must_be_integer' => 'Chat ID must be an integer.',
    'chat_not_found' => 'Chat not found.',
    'file_too_large' => 'File is too large.',

    // Auth validation
    'phone_required' => 'Phone number is required.',
    'phone_not_found' => 'Phone number not found.',
    'phone_field_is_required' => 'Phone field is required.',
    'phone_field_may_not_be_greater_than_20_characters' => 'Phone may not exceed 20 characters.',
    'phone_field_has_already_been_taken' => 'Phone number has already been taken.',
    'phone_field_must_be_unique' => 'Phone number must be unique.',
    'otp_required' => 'Verification code is required.',
    'otp_string' => 'Verification code must be a string.',
    'license_number_already_exists' => 'License number already exists.',

    // Register validation
    'name_field_is_required' => 'First name is required.',
    'name_field_is_required' => 'Name is required.',
    'email_field_is_required' => 'Email is required.',
    'email_field_must_be_valid_email' => 'Email must be valid.',
    'email_field_must_be_a_valid_email_address' => 'Email must be a valid email address.',
    'email_field_must_be_unique' => 'Email must be unique.',
    'email_field_has_already_been_taken' => 'Email has already been taken.',
    'email_already_exists' => 'Email already exists.',
    'city_field_is_required' => 'City is required.',
    'city_field_must_be_valid' => 'City must be valid.',
    'city_id_field_is_required' => 'City ID is required.',
    'city_id_field_must_exist_in_cities_table' => 'City not found.',
    'license_number_field_is_required' => 'License number is required.',

    // Technician specific validation
    'experience_field_must_be_integer' => 'Experience must be an integer.',
    'experience_field_must_be_positive_number' => 'Experience must be a positive number.',
    'bio_field_must_be_string' => 'Bio must be a string.',
    'bio_field_may_not_be_greater_than_1000_characters' => 'Bio may not exceed 1000 characters.',

    // Image validation
    'image_field_is_required' => 'Image is required.',
    'image_field_must_be_valid_image_file' => 'Image must be a valid image file.',
    'image_field_may_not_be_greater_than_20480_kilobytes' => 'Image size may not exceed 20MB.',
    'work_permit_photo_field_is_required' => 'Work permit photo is required.',
    'work_permit_photo_field_must_be_valid_image_file' => 'Work permit photo must be a valid image file.',
    'work_permit_photo_field_may_not_be_greater_than_20480_kilobytes' => 'Work permit photo size may not exceed 20MB.',
    'works_photos_field_must_be_array' => 'Work photos must be an array.',
    'each_works_photo_must_be_valid_image_file' => 'Each work photo must be a valid image file.',
    'each_works_photo_may_not_be_greater_than_20480_kilobytes' => 'Each work photo size may not exceed 20MB.',
    'identity_photo_field_is_required' => 'Identity photo is required.',
    'identity_photo_field_must_be_valid_image_file' => 'Identity photo must be a valid image file.',
    'identity_photo_field_may_not_be_greater_than_20480_kilobytes' => 'Identity photo size may not exceed 20MB.',

    // FCM Token
    'fcm_token_field_must_be_string' => 'FCM token must be a string.',


    // Web: articles & newsletter
    'article_category_not_found' => 'This section does not exist.',
    'newsletter_email_required' => 'Enter your email address.',
    'newsletter_email_invalid' => 'Enter a valid email, like name@example.com.',
    'newsletter_already_subscribed' => 'This email is already subscribed.',

    // Reader accounts (web)
    'auth_email_taken' => 'This email is already registered. Sign in, or reset your password.',
    'auth_email_invalid' => 'Enter a valid email, like name@example.com.',
    'auth_password_rules' => 'Use at least 8 characters, with a letter and a number.',
    'auth_password_mismatch' => 'The password confirmation does not match.',
    'account_interest_invalid' => 'One of the chosen sections is not available.',
    'account_avatar_invalid' => 'The avatar must be a JPG, PNG or WEBP image up to 2 MB.',
    // Comments (web)
    'comment_body_required' => 'Write your comment first.',
    'comment_body_length' => 'A comment is 2 to 2000 characters long.',
    'report_reason_required' => 'Choose a reason for the report.',
];
