# نظام الإشعارات - Notifications System

## نظرة عامة
تم تحديث نظام الإشعارات ليصبح صفحة إرسال فقط مع دعم اللغتين العربية والإنجليزية.

## التغييرات الرئيسية

### 1. صفحة إرسال فقط
- تم إزالة صفحات العرض والتعديل والجدول
- الصفحة الرئيسية الآن هي صفحة الإرسال مباشرة
- بعد الإرسال يتم العودة لنفس الصفحة لإرسال إشعار جديد

### 2. دعم اللغات المتعددة (العربية والإنجليزية)
- حقل `title` يحتوي على نسختين: `title.ar` و `title.en`
- حقل `body` يحتوي على نسختين: `body.ar` و `body.en`
- يتم تخزين البيانات في قاعدة البيانات بصيغة JSON

### 3. UUID
- النظام يستخدم UUID كـ primary key تلقائياً
- يتم توليده تلقائياً عند الإنشاء في الموديل

### 4. إرسال الإشعارات
- يتم تجميع المستخدمين حسب اللغة
- يتم إرسال النص المناسب لكل مجموعة حسب لغتهم
- حالياً: جميع المستخدمين يستقبلون النسخة العربية (افتراضي)

## إضافة حقل اللغة للمستخدمين (اختياري)

لتفعيل إرسال الإشعارات حسب لغة كل مستخدم، قم بالخطوات التالية:

### 1. إضافة حقل اللغة لجدول المستخدمين

أنشئ migration جديد:

```bash
php artisan make:migration add_locale_to_users_table
```

في ملف الـ migration:

```php
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('locale', 2)->default('ar')->after('fcm_token');
        $table->index('locale');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('locale');
    });
}
```

### 2. تحديث نموذج User

أضف `locale` في `$fillable`:

```php
protected $fillable = [
    // ... الحقول الأخرى
    'locale',
];
```

### 3. تشغيل الـ Migration

```bash
php artisan migrate
```

### 4. الكود جاهز!

الكود في `CreateNotification.php` مُعد بالفعل للتعامل مع حقل اللغة:

```php
$usersByLanguage = $users->groupBy(function ($user) {
    return $user->locale ?? 'ar'; // سيستخدم locale إذا كان موجوداً
});
```

## ملاحظات

- النظام يدعم حالياً: `ar` (العربية) و `en` (الإنجليزية)
- يمكن إضافة لغات أخرى بسهولة من خلال إضافة حقول جديدة في الفورم
- إذا لم يكن حقل `locale` موجود، سيتم استخدام العربية كافتراضي
- إذا كانت الترجمة للغة معينة غير متوفرة، سيتم استخدام النسخة العربية

## الملفات المعدلة

- `NotificationResource.php` - إزالة الصفحات غير الضرورية
- `NotificationForm.php` - إضافة حقول اللغات
- `CreateNotification.php` - معالجة البيانات متعددة اللغات وإرساله
