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
    'reservation_create_alert:number' => 'تم إنشاء الحجز  لديك :number دقيقة للدفع قبل أن يُلغي الحجز',
    'create_error' => 'حدث خطأ أثناء إنشاء الحجز',


    // Payment messages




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

    // Payment Methods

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

    // Chat messages

    // Payment messages


    // Web: articles & newsletter
    'article_source_manual' => 'فريق التحرير',
    'article_source_rss' => 'مصدر خارجي',
    'newsletter_subscribed' => 'تم اشتراكك في النشرة. سيصلك العدد الأول هذا الأسبوع.',
    'rss_invalid_feed' => 'تعذّرت قراءة المصدر: الرابط لا يعيد خلاصة RSS أو Atom صالحة.',
    'rss_import_done' => 'تم استيراد :count مقال جديد.',
    'rss_sync_success' => 'ناجحة',
    'rss_sync_failed' => 'فشلت',

    // Reader accounts (web)
    'auth_registered' => 'تم إنشاء حسابك. أرسلنا رابط تأكيد إلى بريدك.',
    'auth_logged_in' => 'تم تسجيل الدخول.',
    'auth_logged_out' => 'تم تسجيل الخروج.',
    'auth_invalid_credentials' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
    'auth_account_suspended' => 'هذا الحساب موقوف. تواصل معنا إن كنت تظن أن هذا خطأ.',
    'auth_email_verified' => 'تم تأكيد بريدك الإلكتروني.',
    'auth_email_already_verified' => 'بريدك الإلكتروني مؤكد بالفعل.',
    'auth_verification_link_invalid' => 'رابط التأكيد غير صالح.',
    'auth_verification_sent' => 'أرسلنا رابط تأكيد جديدًا إلى بريدك.',
    'auth_email_not_verified' => 'أكّد بريدك الإلكتروني أولًا لتتمكن من ذلك.',
    'auth_reset_link_sent' => 'إن كان هذا البريد مسجلًا لدينا، فستصلك رسالة فيها رابط لتعيين كلمة مرور جديدة.',
    'auth_password_reset' => 'تم تعيين كلمة المرور الجديدة. سجّل الدخول بها.',
    'auth_reset_link_invalid' => 'رابط تعيين كلمة المرور غير صالح أو انتهت صلاحيته. اطلب رابطًا جديدًا.',
    'auth_google_code_invalid' => 'انتهت صلاحية جلسة الدخول بحساب Google. حاول مرة أخرى.',
    'account_profile_updated' => 'تم حفظ بيانات حسابك.',
    'account_interests_updated' => 'تم حفظ اهتماماتك.',
    'account_deleted' => 'تم حذف حسابك.',
    'account_wrong_password' => 'كلمة المرور غير صحيحة.',
    'account_email_mismatch' => 'البريد الإلكتروني الذي كتبته لا يطابق بريد حسابك.',
    'mail_greeting' => 'مرحبًا،',
    'mail_verify_subject' => 'أكّد بريدك الإلكتروني في Tech Hub',
    'mail_verify_line' => 'شكرًا لتسجيلك في Tech Hub. اضغط الزر لتأكيد بريدك الإلكتروني.',
    'mail_verify_action' => 'تأكيد البريد الإلكتروني',
    'mail_verify_expiry' => 'ينتهي هذا الرابط بعد 24 ساعة.',
    'mail_reset_subject' => 'تعيين كلمة مرور جديدة في Tech Hub',
    'mail_reset_line' => 'وصلنا طلب لتعيين كلمة مرور جديدة لحسابك.',
    'mail_reset_action' => 'تعيين كلمة مرور جديدة',
    'mail_reset_expiry' => 'ينتهي هذا الرابط بعد :count دقيقة.',
    'mail_ignore_line' => 'إن لم تطلب ذلك، تجاهل هذه الرسالة.',
    'mail_salutation' => "مع التحية،
فريق Tech Hub",
    'mail_send_failed' => 'تعذّر إرسال الرسالة الآن. حاول مرة أخرى بعد دقيقة.',
    // Engagement & comments (web)
    'article_liked' => 'أعجبك هذا المقال.',
    'article_unliked' => 'ألغيت الإعجاب.',
    'article_saved' => 'حُفظ المقال في مكتبتك.',
    'article_unsaved' => 'أُزيل المقال من مكتبتك.',
    'comment_created' => 'نُشر تعليقك.',
    'comment_updated' => 'عُدّل تعليقك.',
    'comment_deleted' => 'حُذف تعليقك.',
    'comment_reply_to_reply' => 'لا يمكن الرد على رد. رُد على التعليق الأصلي.',
    'comment_parent_mismatch' => 'التعليق الذي ترد عليه ليس في هذا المقال.',
    'comment_not_found' => 'هذا التعليق غير موجود.',
    'comment_reported' => 'شكرًا لك، سنراجع هذا التعليق.',
    'comment_already_reported' => 'أبلغت عن هذا التعليق من قبل.',
    'comment_report_own' => 'لا يمكنك الإبلاغ عن تعليقك.',
    'report_reason_spam' => 'إزعاج أو إعلان',
    'report_reason_abuse' => 'إساءة أو تحرش',
    'report_reason_inappropriate' => 'محتوى غير لائق',
    'report_reason_misleading' => 'معلومات مضللة',
    'report_reason_other' => 'سبب آخر',
    'report_status_pending' => 'بانتظار المراجعة',
    'report_status_dismissed' => 'رُفض البلاغ',
    'report_status_removed' => 'حُذف التعليق',
    'admin_new_report_title' => 'بلاغ جديد على تعليق',
    'admin_new_report_body' => 'أبلغ :reporter عن تعليق :author بسبب: :reason',
    'admin_new_contact_title' => 'رسالة تواصل جديدة',
    'admin_new_contact_body' => ':name: :subject',
];
