<?php


return [
    'success' => 'تمت العملية بنجاح.',
    'create_success' => 'تم الإنشاء بنجاح.',
    'update_success' => 'تم التحديث بنجاح.',
    'delete_success' => 'تم الحذف بنجاح.',
    'retrieve_success' => 'تم الاسترجاع بنجاح.',
    'check_success' => 'تم التحقق بنجاح.',
    'check_failure' => 'فشل التحقق.',
    'not_found'=> 'غير موجود',
    'expired'=>"إنتهت صلاحيته",
    'not_started'=>"غير متوفر",
    'used_before'=>"تم إستخدامه من قبل",
    'valid'=>'صالح للإستخدام',
    'wallet'=>'محفظة',
    'minute'=>'دقيقة',
    'account_check_delete_success'=>'تم التحقق من إمكانية حذف الحساب بنجاح.',
    'account_delete_success'=>'تم حذف الحساب بنجاح.',
    'account_cannot_delete_due_to_active_data'=>'لا يمكن حذف الحساب بسبب وجود بيانات نشطة.',
    'cannot_delete_account_with_active_orders'=>'لا يمكن حذف الحساب بسبب وجود طلبات نشطة.',
    'logout_success'=>'تم تسجيل الخروج بنجاح.',
    // Coupon validation messages
    'coupon.invalid_code' => 'كود الكوبون غير صحيح',
    'coupon.unavailable' => 'الكوبون غير متاح للاستخدام',
    'coupon.user_limit_exceeded' => 'لقد وصلت للحد الأقصى لاستخدام هذا الكوبون',
    'reservation_create_alert:number' => 'تم إنشاء الحجز  لديك :number دقيقة للدفع قبل أن يُلغي الحجز',
    'reservation_expired' => 'لقد تجاوزت الحد الأقصى لوقت الانتظار للدفع',
    'reservation_not_expired' => 'الحجز لا يزال صالحًا',
    'reservation_not_found' => 'الحجز غير موجود',
    'reservation_time_must_be_future' => 'عند الحجز لليوم، يجب أن يكون الوقت على الأقل بعد ساعة من الآن',
    'create_error' => 'حدث خطأ أثناء إنشاء الحجز',


    // Payment messages
    'payment_processed_successfully' => 'تمت عملية الدفع بنجاح',
    'insufficient_wallet_balance' => 'رصيد المحفظة غير كافٍ',
    'reservation_payment_failed' => 'فشلت عملية الدفع، يرجى المحاولة مرة أخرى',
    'reservation_not_in_payment_status' => 'الحجز ليس في حالة انتظار الدفع',
    'reservation_not_in_payment_status_or_expired' => 'الحجز ليس في حالة انتظار الدفع أو منقضي',




    // Status messages
    'status_updated' => 'تم تحديث الحالة',
    'status_updated_successfully' => 'تم تحديث الحالة بنجاح',
    'invalid_current_status' => 'الحالة الحالية غير صالحة',
    'invalid_status_transition' => 'لا يمكن الانتقال لهذه الحالة',
    'invalid_confirm_status' => 'لا يمكن تأكيد الطلب في هذه الحالة',

    // User and Authorization messages
    'unauthorized_action' => 'غير مصرح لك بتنفيذ هذا الإجراء',
    'user_not_found' => 'المستخدم غير موجود',

    // Contact and Rating messages
    'contact_submitted_successfully' => 'تم إرسال رسالتك بنجاح',
    'rateUserd_successfully' => 'تم التقييم بنجاح',
    'ratings_fetched_successfully' => 'تم جلب التقييمات بنجاح',

    // Payment Methods
    'refunded' => 'مسترد',
    'pay_when_arrive' => 'الدفع عند الوصول',
    'apple_pay' => 'آبل باي',
    'master_card' => 'بطاقة ائتمان',
    'visa' => 'فيزا',

    // OTP messages
    'invalid_otp' => 'رمز التحقق غير صحيح',
    'otp_expired' => 'انتهت صلاحية رمز التحقق',

    // Auth messages
    'phone_check_success' => 'تم التحقق من رقم الهاتف بنجاح',
    'login_success' => 'تم تسجيل الدخول بنجاح',
    'register_success' => 'تم التسجيل بنجاح',

    // Location messages
    'location_update_success' => 'تم تحديث الموقع بنجاح',

    // Profile messages
    'profile_get_success' => 'تم جلب الملف الشخصي بنجاح',
    'profile_update_success' => 'تم تحديث الملف الشخصي بنجاح',

    // Coupon messages
    'coupon_applied_success' => 'تم تطبيق الكوبون بنجاح',
    'coupon_removed_success' => 'تم إزالة الكوبون بنجاح',

    // Chat messages
    'chat_is_locked' => 'المحادثة مغلقة',
    'messages_retrieved_successfully' => 'تم جلب الرسائل بنجاح',
    'message_sent_successfully' => 'تم إرسال الرسالة بنجاح',

    // Payment messages
    'payment_initiated_success' => 'تم الدفع بنجاح',

];
