<?php

namespace Database\Seeders;

use App\Enums\Shared\LangEnum;

/**
 * Long-form demo articles written by the Tech Hub team, each with a full cover. They come first
 * in DemoArticles::all(), so they are the newest and fill the top of the front page.
 */
final class DemoLongReads
{
    public static function all(): array
    {
        return [
            [
                'slug' => 'ai-in-the-classroom-ar',
                'category' => 'ai',
                'lang' => LangEnum::ARABIC,
                'featured' => true,
                'cover' => '1620712943543-bcc4688e7485',
                'title' => 'الذكاء الاصطناعي يدخل الفصل: كيف يغيّر طريقة تعلّمنا؟',
                'excerpt' => 'من المعلّم الخصوصي الذي لا يتعب إلى الواجب الذي يكتبه النموذج بدلًا من الطالب: قراءة هادئة في ما يكسبه التعليم من الذكاء الاصطناعي، وما قد يخسره إن لم ننتبه.',
                'body' => <<<'MD'
قبل سنوات قليلة كان السؤال في أي قاعة دراسية: «هل مسموح استخدام الآلة الحاسبة؟». اليوم صار السؤال أكبر بكثير: ماذا نفعل حين يستطيع برنامج على هاتف الطالب أن يشرح الدرس، ويحل المسألة، ويكتب المقال، ويترجم المرجع، في أقل من دقيقة؟

هذا المقال ليس احتفالًا بالتقنية ولا تحذيرًا منها. هو محاولة لفهم ما يحدث فعلًا داخل الفصول والمدرجات، وما الذي يمكن أن يفعله الطالب والمعلّم ليخرج كلاهما رابحًا.

## المعلّم الخصوصي الذي لا يتعب

أقدم حلم في التعليم هو أن يحصل كل طالب على معلّم خاص يعرف مستواه ويصبر عليه. لم يكن ذلك ممكنًا إلا لقلة قادرة على دفع ثمنه. النماذج اللغوية غيّرت المعادلة: يمكن للطالب أن يسأل السؤال نفسه عشر مرات بصيغ مختلفة دون أن يشعر بالحرج، وأن يطلب مثالًا أبسط، أو تشبيهًا من حياته اليومية، أو تمرينًا إضافيًا على النقطة التي لم يفهمها.

الفرق الحقيقي ليس في سرعة الإجابة، بل في **الحوار**. الطالب الذي يسأل «لماذا؟» بعد كل خطوة يتعلم أكثر من الطالب الذي يحصل على الحل جاهزًا. وحين يُستخدم النموذج كمحاور يطرح الأسئلة بدلًا من أن يجيب عنها، يصبح أداة تعليمية قوية فعلًا.

## الواجب الذي يكتبه غيرك

على الجانب الآخر، يعرف كل معلّم اليوم شكل الإجابة التي كتبها نموذج: منظمة أكثر من اللازم، عامة أكثر من اللازم، وخالية من أخطاء الطالب الحقيقية التي كانت تكشف كيف يفكر. المشكلة ليست أخلاقية فقط؛ الطالب الذي يسلّم واجبًا لم يكتبه يخسر الشيء الوحيد الذي صُمّم الواجب من أجله: **التمرين**.

العضلة لا تقوى إذا حمل غيرك الأثقال عنك. والتفكير كذلك.

لهذا بدأت مؤسسات تعليمية كثيرة تغيّر شكل التقييم نفسه بدلًا من مطاردة الأدوات:

- **مناقشة شفهية قصيرة** بعد تسليم المشروع، يشرح فيها الطالب قراراته بكلماته.
- **تقييم المسار لا النتيجة:** مسودات متتالية، وسجل بالتعديلات وأسبابها.
- **مسائل مرتبطة بسياق محلي** يصعب أن يعرفه نموذج عام: بيانات من الحي، أو مشكلة من مشروع حقيقي.
- **السماح الصريح بالأداة** مع شرط توثيق كيف استُخدمت، تمامًا كما نوثّق المراجع.

## ما الذي يجب أن يتعلمه الطالب الآن؟

إذا كانت الآلة تستطيع تلخيص أي نص، فما قيمة أن يتعلم الطالب التلخيص؟ القيمة في أن يعرف **ما الذي يستحق أن يُلخَّص**، وأن يلاحظ حين يحذف الملخص فكرة جوهرية. المهارات التي ترتفع قيمتها في هذا العصر هي تلك التي تقف فوق الأداة لا تحتها:

1. **طرح السؤال الجيد:** نصف الإجابة في صياغة السؤال.
2. **التحقق:** مقارنة ما يقوله النموذج بالمصدر الأصلي، واكتشاف الثقة الزائفة في إجاباته.
3. **الكتابة بصوتك:** النموذج يكتب بصوت متوسط يشبه الجميع، والكتابة الجيدة تشبه صاحبها.
4. **فهم الأساسيات:** لا يمكنك أن تراجع كودًا أو معادلة أو ترجمة إن لم تفهم المادة نفسها.

> الأداة لا تجعلك خبيرًا، لكنها تجعل الخبير أسرع بكثير. والسؤال هو: أيهما تريد أن تكون؟

## المعلّم ليس في خطر، لكن دوره يتغير

الخوف من أن تحل الآلة محل المعلّم يتكرر مع كل تقنية جديدة: الإذاعة، ثم التلفاز، ثم الإنترنت. في كل مرة اكتشفنا أن الجزء الأهم من التعليم ليس نقل المعلومة، بل **التحفيز والتوجيه وبناء الثقة**. الطالب يتعلم لأن شخصًا يؤمن بقدرته طلب منه أن يحاول مرة أخرى.

ما يتغير هو توزيع الوقت. المعلّم الذي كان يقضي ساعات في تصحيح أخطاء متكررة يمكنه أن يترك جزءًا من ذلك للأداة، ويخصص وقته للنقاش والمشروعات والطلاب الذين يحتاجون اهتمامًا أكبر. كما يمكنه أن يجهّز في دقائق تمارين بمستويات مختلفة لفصل واحد، وهو أمر كان شبه مستحيل.

## نصائح عملية للطالب

إن كنت طالبًا وتريد أن تستفيد من هذه الأدوات دون أن تخدع نفسك، جرّب هذه القواعد البسيطة:

- حاول حل المسألة وحدك أولًا، ثم اطلب من النموذج أن **يراجع** محاولتك لا أن يحلها.
- اطلب منه أن يسألك أسئلة اختبارية عن الدرس بدلًا من أن يشرحه لك مرة أخرى.
- لا تنسخ أي معلومة رقمية أو تاريخية دون أن تتحقق منها في مصدر موثوق.
- اكتب ملاحظاتك بخط يدك أو بكلماتك؛ إعادة الصياغة نفسها جزء من التعلّم.
- كن صريحًا مع معلّمك بشأن الأدوات التي استخدمتها؛ الشفافية تبني الثقة.

## الخلاصة

الذكاء الاصطناعي في التعليم ليس خيرًا مطلقًا ولا شرًا مطلقًا. هو مكبّر صوت: يكبّر فضول الطالب الفضولي، ويكبّر كسل من يبحث عن طريق مختصر. الفرق بين الحالتين لا تصنعه الأداة، بل تصنعه الطريقة التي نصمم بها الدرس والتقييم، والعادات التي يبنيها كل واحد منا.

في فريق تك هب سنتابع هذا الملف في مقالات قادمة، بتجارب حقيقية من طلاب ومعلمين في جامعات عربية. إن كانت لديك تجربة تحب أن تشاركها، فمساحة التعليقات بالأسفل لك.
MD,
            ],
            [
                'slug' => 'building-apis-developers-love-ar',
                'category' => 'programming',
                'lang' => LangEnum::ARABIC,
                'cover' => '1519389950473-47ba0277781c',
                'title' => 'من الفكرة إلى الإنتاج: دليل عملي لبناء واجهة برمجية يحبها المطورون',
                'excerpt' => 'الواجهة البرمجية الجيدة لا تُقاس بعدد الخصائص، بل بعدد الأسئلة التي لا يحتاج المطور أن يسألها. دليل خطوة بخطوة من التصميم إلى التوثيق والمراقبة.',
                'body' => <<<'MD'
كل تطبيق حديث تقريبًا يتحدث مع خادم عبر واجهة برمجية (API). تطبيق الهاتف، ولوحة التحكم، والموقع، وحتى الساعة الذكية. ومع ذلك فإن أغلب المطورين يتذكرون واجهة برمجية أرهقتهم: أسماء غير متسقة، أخطاء لا تشرح شيئًا، وتوثيق قديم لا يطابق الواقع.

في هذا الدليل نمر على المراحل التي نتبعها في فريق تك هب عند بناء أي واجهة جديدة، مع أمثلة من مشروعنا نفسه.

## ١. ابدأ من الشاشة لا من قاعدة البيانات

الخطأ الأشهر أن تصمم الواجهة كنسخة من جداول قاعدة البيانات. المستخدم الحقيقي للواجهة هو مطور الواجهة الأمامية، وهو يفكر في **الشاشات**: صفحة المقال تحتاج العنوان والغلاف والقسم وعدد الإعجابات وهل أعجب القارئ بالمقال أم لا. صمّم الاستجابة لتخدم هذه الشاشة في طلب واحد، لا في خمسة طلبات متتالية.

اسأل نفسك قبل كتابة أي سطر:

- من سيستدعي هذا المسار، ومن أي شاشة؟
- ما أقل قدر من البيانات يحتاجه ليعرض الشاشة كاملة؟
- ماذا يحدث حين يكون المستخدم زائرًا غير مسجّل؟

## ٢. شكل واحد لكل الاستجابات

اتفق مع فريقك على غلاف ثابت لكل استجابة، ناجحة كانت أو فاشلة. هذا ما نستخدمه:

```json
{
  "status": true,
  "message": "تم بنجاح",
  "data": { "id": 12, "title": "..." },
  "pagination": null
}
```

حين يعرف مطور الواجهة الأمامية أن كل استجابة لها الشكل نفسه، يكتب دالة واحدة تتعامل مع الأخطاء والرسائل والتقسيم إلى صفحات، وينتهي الأمر.

## ٣. الأسماء عقد طويل الأمد

اسم الحقل الذي تنشره اليوم سيعيش سنوات، لأن تطبيقات لا تملك تحديثها ستعتمد عليه. لذلك:

- اختر نمطًا واحدًا وطبّقه في كل مكان: `published_at` لا `publishDate` في مسار و`date_published` في آخر.
- استخدم أسماء تصف المعنى لا التنفيذ: `is_featured` أوضح من `flag_2`.
- القيم الثابتة مثل الحالة واللغة نعيدها بشكل `{ id, name }`، حتى تعرض الواجهة الاسم المترجم دون أن تحفظ جدولًا خاصًا بها.

## ٤. الأخطاء جزء من التصميم

رسالة الخطأ هي المكان الذي يقضي فيه المطور أطول وقت مع واجهتك. اجعلها مفيدة:

| الحالة | الرمز | رسالة جيدة |
|---|---|---|
| حقل مطلوب ناقص | 422 | «البريد الإلكتروني مطلوب» |
| غير مسجّل | 401 | «سجّل الدخول للمتابعة» |
| لا يملك الصلاحية | 403 | «أكّد بريدك الإلكتروني أولًا» |
| مورد غير موجود | 404 | «المقال غير موجود أو حُذف» |

لاحظ أن كل رسالة تقول للمستخدم **ماذا يفعل بعد ذلك**، لا مجرد أن شيئًا ما فشل.

## ٥. التحقق من المدخلات قبل أي منطق

لا تثق بأي قيمة تأتي من العميل. في Laravel نضع قواعد التحقق في كلاس منفصل (Form Request)، فيبقى المتحكم نظيفًا، ويحصل المطور على رسالة واضحة قبل أن يلمس الطلب قاعدة البيانات:

```php
public function rules(): array
{
    return [
        'body' => ['required', 'string', 'max:2000'],
        'parent_id' => ['nullable', 'integer', 'exists:comments,id'],
    ];
}
```

## ٦. الأداء: لا تنتظر الشكوى

أكثر مشكلات الأداء شيوعًا في الواجهات البرمجية ليست في الخوارزميات بل في **عدد الاستعلامات**. قائمة من عشرين مقالًا قد تنفذ واحدًا وعشرين استعلامًا إن نسيت تحميل العلاقات مسبقًا. راقب عدد الاستعلامات في كل مسار أثناء التطوير، وضع حدًا لعدد العناصر في الصفحة الواحدة، وأضف فهارس للأعمدة التي تبحث بها وترتّب.

## ٧. التوثيق الذي لا يكذب

أفضل توثيق هو الذي يُكتب بجانب الكود ويتحدث معه. في مشروعنا يوجد ملف واحد في الواجهة الأمامية يجمع كل المسارات، وأنواع TypeScript تصف كل استجابة. حين يتغير شكل الاستجابة في الخادم، يفشل البناء في الواجهة الأمامية فورًا بدلًا من أن يكتشف المستخدم المشكلة.

إن كانت واجهتك عامة، فأضف أمثلة حقيقية قابلة للنسخ لكل مسار: الطلب، والاستجابة الناجحة، واستجابة خطأ واحدة على الأقل.

## ٨. الإصدارات والتغييرات

ضع رقم الإصدار في المسار من اليوم الأول (`/api/v1/...`) حتى لو ظننت أنك لن تحتاجه. إضافة حقل جديد لا تكسر أحدًا، أما حذف حقل أو تغيير معناه فيحتاج إصدارًا جديدًا وفترة انتقالية يعمل فيها الإصداران معًا.

## الخلاصة

الواجهة البرمجية منتج، ومستخدمها مطور مشغول. كل قرار صغير، من اسم حقل إلى نص رسالة خطأ، إما يوفر عليه دقائق أو يكلفه ساعات. ابدأ من الشاشة، وحّد الشكل، اجعل الأخطاء تتكلم، واختبر كل شيء. وفي المقال القادم من هذه السلسلة سنتحدث عن الاختبارات الآلية للواجهات البرمجية، وكيف تكتب اختبارًا يحميك من نفسك.
MD,
            ],
            [
                'slug' => 'team-security-plan-ar',
                'category' => 'security',
                'lang' => LangEnum::ARABIC,
                'cover' => '1573164713988-8665fc963095',
                'title' => 'خطة أمان رقمي لفريقك الصغير في عشر خطوات',
                'excerpt' => 'لا تحتاج قسم أمن معلومات كاملًا لتحمي شركتك الناشئة أو فريق مشروعك. عشر خطوات عملية، مرتبة من الأسهل إلى الأصعب، تغلق أغلب الأبواب التي يدخل منها المهاجمون.',
                'body' => <<<'MD'
حين نسمع عن اختراق كبير نتخيل مهاجمًا عبقريًا يكسر أنظمة معقدة. الواقع أقل إثارة بكثير: أغلب الحوادث تبدأ بكلمة مرور مكررة، أو رسالة تصيّد مقنعة، أو جهاز لم يُحدَّث منذ شهور، أو ملف إعدادات رُفع على مستودع عام بالخطأ.

الخبر الجيد أن هذه الأبواب يمكن إغلاقها بخطوات بسيطة لا تحتاج ميزانية كبيرة. إليك خطة من عشر خطوات، مرتبة بحيث تبدأ بما يعطيك أكبر حماية بأقل جهد.

## ١. مدير كلمات مرور للجميع

اطلب من كل عضو في الفريق استخدام مدير كلمات مرور، وكلمة مرور فريدة لكل خدمة. هذه الخطوة وحدها تمنع أشهر سيناريو اختراق: تسريب كلمة المرور من موقع ضعيف ثم تجربتها على البريد والخدمات الأخرى.

## ٢. التحقق بخطوتين، بلا استثناء

فعّل التحقق بخطوتين على البريد، ومستودع الكود، وخدمات الاستضافة، والحسابات البنكية، ولوحات التحكم. فضّل تطبيقات المصادقة أو مفاتيح الأمان أو مفاتيح المرور (Passkeys) على الرسائل النصية متى أمكن.

## ٣. البريد هو المفتاح الرئيسي

من يملك بريدك يملك القدرة على إعادة تعيين كلمة مرور كل حساب آخر. لذلك احمِ حسابات البريد قبل أي شيء، وراجع من يملك صلاحية الدخول إلى البريد الرسمي للشركة، واحذف حسابات من غادروا الفريق في يوم مغادرتهم نفسه.

## ٤. تدريب قصير على التصيّد

لا تحتاج دورة طويلة. جلسة من ثلاثين دقيقة كل بضعة أشهر تكفي لتعليم الفريق علامات الرسالة المشبوهة:

- إلحاح غير مبرر: «يجب الرد خلال ساعة».
- رابط لا يطابق اسم الجهة عند تمرير المؤشر عليه.
- طلب بيانات دخول أو تحويل مالي عبر البريد.
- مرفق غير متوقع، حتى لو بدا أنه من زميل.

والقاعدة الذهبية: إن شككت، تحقق بقناة أخرى. اتصل بالشخص هاتفيًا بدلًا من الرد على الرسالة.

## ٥. التحديثات التلقائية

فعّل التحديث التلقائي لأنظمة التشغيل والمتصفحات على كل الأجهزة. الثغرات المعروفة تُستغل بعد نشرها بفترة قصيرة، والجهاز غير المحدّث هدف سهل.

## ٦. الأسرار لا تعيش في الكود

مفاتيح الخدمات، وكلمات مرور قواعد البيانات، وأسرار تسجيل الدخول عبر الحسابات الخارجية مكانها متغيرات البيئة أو مدير أسرار، لا ملفات الكود. أضف ملف الإعدادات المحلي إلى قائمة التجاهل في Git من اليوم الأول، وإن رُفع سر بالخطأ فلا يكفي حذفه: **غيّره فورًا**، لأن سجل المستودع يحتفظ به.

## ٧. أقل صلاحية ممكنة

ليس كل عضو في الفريق يحتاج صلاحية المدير على كل شيء. امنح كل شخص ما يحتاجه لعمله فقط، وراجع الصلاحيات كل ربع سنة. في لوحات التحكم استخدم أدوارًا واضحة مثل محرر ومراجع ومدير، بدلًا من حساب واحد مشترك يعرف الجميع كلمة مروره.

## ٨. نسخ احتياطي جربته فعلًا

النسخة الاحتياطية التي لم تجرب استعادتها مجرد أمنية. ضع جدولًا للنسخ الاحتياطي لقاعدة البيانات والملفات المهمة، واحتفظ بنسخة منفصلة عن الخادم الأساسي، وجرّب الاستعادة على بيئة تجريبية مرة كل فترة. هذه الخطوة هي ما يحميك من برامج الفدية ومن الأخطاء البشرية أيضًا، مثل أمر حذف نُفّذ على قاعدة البيانات الخطأ.

## ٩. سجلات تكفي لتعرف ماذا حدث

حين يقع حادث، أول سؤال هو: ماذا حدث ومتى؟ احتفظ بسجلات تسجيل الدخول والعمليات الحساسة في التطبيق: من حذف المحتوى، ومن غيّر الصلاحيات، ومن دخل من مكان غير معتاد. ولا تسجّل كلمات المرور أو الرموز السرية في السجلات أبدًا.

## ١٠. خطة من صفحة واحدة لليوم السيئ

اكتب صفحة واحدة تجيب عن أسئلة بسيطة: من نبلغ أولًا؟ كيف نغيّر كل الأسرار بسرعة؟ كيف نوقف تسجيل الدخول مؤقتًا؟ كيف نتواصل مع المستخدمين إن تأثرت بياناتهم؟ وجود الإجابات مكتوبة مسبقًا يوفر ساعات من الارتباك في أسوأ لحظة ممكنة.

## من أين تبدأ اليوم؟

إن لم يكن لديك وقت إلا لثلاث خطوات هذا الأسبوع، فابدأ بهذه:

1. مدير كلمات مرور وكلمات مرور فريدة للجميع.
2. التحقق بخطوتين على البريد ومستودع الكود والاستضافة.
3. مراجعة المستودعات بحثًا عن أي أسرار مرفوعة، وتغييرها إن وُجدت.

> الأمان ليس منتجًا تشتريه مرة واحدة، بل عادة يبنيها الفريق يومًا بعد يوم.

في مقال قادم سنشرح كيف تحمي تطبيق ويب من الهجمات الشائعة على مستوى الكود: حقن الاستعلامات، والبرمجة النصية عبر المواقع، وتزوير الطلبات.
MD,
            ],
            [
                'slug' => 'data-centers-hidden-factories-ar',
                'category' => 'devices',
                'lang' => LangEnum::ARABIC,
                'cover' => '1558494949-ef010cbdcc31',
                'title' => 'مراكز البيانات: المصانع الخفية خلف كل ضغطة زر',
                'excerpt' => 'حين تشاهد مقطعًا أو ترسل رسالة أو تسأل نموذج ذكاء اصطناعي، يعمل في مكان ما مبنى ضخم مليء بالخوادم والكابلات وأنظمة التبريد. جولة داخل المصانع التي لا نراها.',
                'body' => <<<'MD'
نتحدث عن «السحابة» كأنها شيء خفيف يطفو فوقنا. لكن السحابة في الحقيقة ثقيلة جدًا: مبانٍ بمساحة ملاعب كرة قدم، وآلاف الخوادم المرصوصة في خزائن معدنية، وكابلات تمتد لكيلومترات، وأنظمة تبريد تعمل ليلًا ونهارًا، ومحطات كهرباء احتياطية تنتظر لحظة انقطاع قد لا تأتي أبدًا.

في هذا المقال نأخذك في جولة داخل مركز بيانات، ونشرح لماذا أصبحت هذه المباني من أهم البنى التحتية في عصرنا.

## ماذا يوجد في الداخل؟

حين تدخل قاعة الخوادم أول ما تلاحظه هو **الصوت**: هدير مستمر لآلاف المراوح. ثم تلاحظ الترتيب: صفوف طويلة من الخزائن، كل خزانة تحمل عشرات الخوادم فوق بعضها، وأضواء صغيرة خضراء وزرقاء تومض بلا توقف.

مكونات أي مركز بيانات تقريبًا:

- **الخوادم:** حواسيب بلا شاشات ولا لوحات مفاتيح، مصممة لتعمل بلا توقف لسنوات.
- **التخزين:** أنظمة تحمل كميات هائلة من الأقراص، مع نسخ متعددة لكل ملف.
- **الشبكة:** محولات وموجهات وكابلات ألياف ضوئية تربط الخوادم ببعضها وبالعالم.
- **الطاقة:** خطوط كهرباء متعددة، وبطاريات ضخمة، ومولدات تعمل خلال ثوانٍ من الانقطاع.
- **التبريد:** لأن كل واط من الكهرباء يدخل الخادم يخرج حرارة يجب التخلص منها.

## معركة الحرارة

التبريد هو التحدي الأكبر في أي مركز بيانات. الخوادم تعمل بكفاءة في نطاق حرارة محدد، وأي ارتفاع كبير يعني أعطالًا وتوقفًا. لذلك تُرتب الخزائن في ممرات «ساخنة» و«باردة»: الهواء البارد يدخل من أمام الخوادم، والهواء الساخن يخرج من خلفها إلى ممر معزول يُسحب منه.

مع انتشار الذكاء الاصطناعي ارتفعت كثافة الحرارة كثيرًا، لأن معالجات الرسوميات المستخدمة في تدريب النماذج وتشغيلها تستهلك طاقة أعلى بكثير من الخوادم التقليدية. لهذا بدأت مراكز كثيرة تعتمد **التبريد السائل**: سوائل تمر في أنابيب ملاصقة للمعالجات مباشرة، أو حتى غمر الخوادم بالكامل في سوائل خاصة لا توصل الكهرباء.

## لماذا يهم المكان؟

اختيار موقع مركز البيانات قرار معقد يتأثر بعوامل كثيرة:

1. **قرب المستخدمين:** كلما كان الخادم أقرب، كان زمن الاستجابة أقل. ولهذا تبني الشركات الكبرى مراكز في مناطق مختلفة من العالم.
2. **الطاقة:** توفرها وسعرها ومصدرها، ويزداد الاهتمام بالطاقة المتجددة.
3. **المناخ:** المناطق الباردة توفر في تكلفة التبريد، والمناطق الحارة تحتاج حلولًا أذكى.
4. **الاستقرار والقوانين:** بعض الدول تشترط أن تبقى بيانات مواطنيها داخل حدودها.
5. **الربط الشبكي:** القرب من نقاط تبادل الإنترنت ومسارات الكابلات البحرية.

في منطقتنا العربية تتسارع الاستثمارات في مراكز البيانات، مدفوعة بنمو الخدمات الرقمية الحكومية والتجارة الإلكترونية، وبالحاجة إلى تقديم الخدمات بسرعة أعلى للمستخدمين المحليين.

## «تسع تسعات» وفلسفة الاحتياط

شعار أي مركز بيانات جاد هو: **لا شيء يجب أن يتوقف**. لذلك كل مكوّن مهم له بديل جاهز: مزودا كهرباء لكل خادم، ومساران للشبكة، ونسخ متعددة من البيانات في أماكن مختلفة. وحين تقرأ أن خدمة ما تعد بتوفر يقارب مئة في المئة، فخلف هذا الرقم طبقات من الاحتياط والمراقبة والفرق الجاهزة على مدار الساعة.

ومع ذلك تقع الأعطال. أشهر الانقطاعات التي سمعت عنها لم تكن بسبب حريق أو زلزال في الغالب، بل بسبب خطأ في إعدادات الشبكة، أو تحديث برمجي انتشر بسرعة على آلاف الخوادم قبل اكتشاف المشكلة.

## الثمن البيئي

مراكز البيانات تستهلك نسبة ملحوظة ومتزايدة من كهرباء العالم، وبعضها يستهلك كميات كبيرة من المياه في التبريد. لذلك تتجه الصناعة إلى:

- رفع كفاءة الطاقة، بحيث يذهب أكبر قدر من الكهرباء إلى الحوسبة نفسها لا إلى التبريد والإضاءة.
- إعادة استخدام الحرارة المهدرة في تدفئة المباني القريبة في بعض الدول.
- توقيع عقود طويلة لشراء الطاقة الشمسية وطاقة الرياح.

## ماذا يعني هذا لك كمطور؟

حين تكتب كودًا يعمل على السحابة، فأنت تستأجر جزءًا من هذه المصانع. الكود غير الفعّال لا يكلفك مالًا فقط، بل يستهلك كهرباء حقيقية في مكان ما. الاستعلام الذي يُنفّذ ألف مرة بدلًا من مرة واحدة، والصورة التي تُرسل بحجمها الكامل لهاتف صغير، والخادم الذي يعمل طوال الليل بلا حاجة: كلها تفاصيل صغيرة تتراكم.

> في المرة القادمة التي تضغط فيها زر «إرسال»، تذكّر أن رسالتك قطعت رحلة عبر كابلات وخوادم ومبانٍ لم ترها أبدًا، وعادت إليك في أقل من ثانية.
MD,
            ],
            [
                'slug' => 'graduation-project-to-startup-ar',
                'category' => 'startups',
                'lang' => LangEnum::ARABIC,
                'cover' => '1580894908361-967195033215',
                'title' => 'من مشروع تخرج إلى شركة ناشئة: ما لا يخبرك به أحد',
                'excerpt' => 'آلاف المشاريع الذكية تنتهي في درج بعد يوم المناقشة. ما الذي يحتاجه مشروع تخرج ليعيش بعد الجامعة؟ دروس عملية عن المستخدم الأول، والفريق، والوقت، والمال.',
                'body' => <<<'MD'
في كل عام تُناقش في جامعاتنا آلاف مشاريع التخرج. كثير منها يحل مشكلة حقيقية، وبعضها مكتوب بجودة تضاهي منتجات تجارية. ثم يأتي يوم المناقشة، يحصل الفريق على تقدير ممتاز، يلتقط صورة جماعية، ويتفرق كل واحد إلى طريقه. ويبقى المشروع في مستودع لا يزوره أحد.

هل يمكن أن تكون النهاية مختلفة؟ نعم، لكن ليس بالطريقة التي يتخيلها أغلب الطلاب.

## المشروع ليس شركة، والشركة ليست كودًا

أول صدمة يواجهها من يحاول تحويل مشروعه إلى شركة هي أن **الكود هو الجزء الأسهل**. المشروع الجامعي يُقيَّم على جودة التصميم واكتمال الخصائص. الشركة تُقيَّم على سؤال واحد: هل يوجد أشخاص يحتاجون هذا الشيء بما يكفي ليستخدموه بانتظام، أو يدفعوا مقابله؟

لجنة المناقشة لن تسألك هذا السؤال، لكن السوق سيسأله في اليوم الأول.

## ابحث عن المستخدم الأول قبل المستثمر الأول

يحلم كثيرون بعرض مشروعهم على مستثمر. لكن المستثمر الجاد سيسألك فورًا: كم مستخدمًا لديك؟ ماذا يقولون؟ كم منهم عاد بعد أسبوع؟

ابدأ بعشرة مستخدمين حقيقيين تعرفهم بالاسم:

- اجلس معهم وشاهدهم يستخدمون المنتج دون أن تشرح شيئًا.
- لاحظ أين يتوقفون، وأين يرتبكون، وماذا يتجاهلون تمامًا.
- اسألهم: ماذا كنت تفعل قبل هذا المنتج؟ وماذا ستفعل إن اختفى غدًا؟

إن كانت الإجابة عن السؤال الأخير «لا شيء، سأعود لطريقتي القديمة» فهذه إشارة مهمة يجب أن تسمعها مبكرًا.

## الفريق: أصعب قرار ستتخذه

فريق التخرج اجتمع غالبًا لأسباب عملية: صداقة، أو تقارب في الدرجات، أو توزيع من المشرف. هذا لا يعني أنه الفريق المناسب لشركة. قبل أن تقرروا الاستمرار معًا، تحدثوا بصراحة عن أسئلة غير مريحة:

1. **كم ساعة أسبوعيًا** يستطيع كل واحد أن يمنح المشروع بعد التخرج والوظيفة والخدمة العسكرية والسفر؟
2. **من يتخذ القرار** حين يختلف الفريق؟
3. **كيف تُقسم الحصص**، وماذا يحدث لحصة من يغادر بعد ستة أشهر؟
4. **من يتولى الجانب التجاري؟** فريق من ثلاثة مبرمجين بلا أحد يتحدث مع العملاء سيبني منتجًا جميلًا لا يعرف عنه أحد.

كتابة اتفاق بسيط بين المؤسسين في البداية، حتى لو بدا رسميًا أكثر من اللازم بين أصدقاء، يحمي الصداقة قبل أن يحمي الشركة.

## صغّر المشروع، لا تكبّره

مشروع التخرج غالبًا مليء بالخصائص لأن اللجنة تحب الاكتمال. المنتج الناشئ يحتاج العكس: **خاصية واحدة** تحل مشكلة واحدة بشكل ممتاز. احذف كل ما لا يستخدمه المستخدمون العشرة الأوائل. ستكتشف أن التطبيق الذي استغرق عامًا يمكن أن يصبح منتجًا أوضح في أسابيع.

## المال: أقل مما تظن وأكثر مما تتمنى

لا تحتاج تمويلًا كبيرًا لتبدأ. الاستضافة في البداية رخيصة، وكثير من الخدمات تقدم خططًا مجانية أو أرصدة للطلاب والشركات الناشئة. لكنك تحتاج **وقتًا**، والوقت هو المال الحقيقي في هذه المرحلة. الخيارات الواقعية أمامك:

- العمل على المشروع بجانب وظيفة، بوتيرة أبطأ لكن بلا ضغط مالي.
- التقدم لحاضنات ومسرّعات الأعمال الجامعية والإقليمية، التي تقدم تمويلًا صغيرًا وإرشادًا ومساحة عمل.
- المشاركة في مسابقات ريادة الأعمال، لا من أجل الجائزة فقط، بل من أجل الملاحظات والعلاقات.

## علامات أن الوقت حان للتوقف

ليس كل مشروع يجب أن يصبح شركة، والتوقف في الوقت المناسب نجاح أيضًا. فكّر بجدية في التوقف إن:

- مرت شهور ولم تجد مستخدمًا واحدًا يعود من تلقاء نفسه.
- فقد الفريق الحماس ولم يعد أحد يعمل إلا بضغط من الآخرين.
- اكتشفت أن المشكلة التي تحلها ليست مؤلمة بما يكفي ليهتم بها أحد.

ما تعلمته لن يضيع: مهارات العمل مع مستخدمين حقيقيين، واتخاذ القرارات تحت عدم اليقين، والعمل في فريق صغير بموارد محدودة، كلها أشياء يبحث عنها أصحاب العمل والمستثمرون معًا.

> أفضل مشروع تخرج ليس الذي حصل على أعلى تقدير، بل الذي علّم أصحابه كيف يبنون الشيء التالي.

هذا الموقع نفسه بدأ مشروع تخرج لثلاثة طلاب. وما زلنا نتعلم كل يوم من قرائنا، ومنك أنت أيضًا: أخبرنا في التعليقات عن مشروع تخرجك، وأين وصل.
MD,
            ],
            [
                'slug' => 'satellite-internet-explained',
                'category' => 'devices',
                'lang' => LangEnum::ENGLISH,
                'cover' => '1446776811953-b23d57bd21aa',
                'title' => 'Satellite Internet, Explained: How a Dish on Your Roof Talks to Space',
                'excerpt' => 'Low-orbit constellations promise fast internet almost anywhere on Earth. Here is how the signal actually travels, why orbit height changes everything, and where the trade-offs still hide.',
                'body' => <<<'MD'
For most of the internet's history, getting online meant a cable in the ground: copper, then fibre, running from an exchange to your street. That works beautifully in cities and badly almost everywhere else. Laying fibre across mountains, deserts and scattered villages is slow and expensive, and for billions of people the business case never added up.

Satellite internet has existed for decades as the fallback of last resort: slow, expensive, and laggy. In the last few years that has changed quickly. Here is what is actually going on above our heads.

## The old way: one satellite, very far away

Traditional internet satellites sit in **geostationary orbit**, about 35,786 km above the equator. At that height a satellite circles the Earth exactly once a day, so from the ground it appears to hang still in the sky. That is convenient: point your dish once and forget it. Three satellites can cover most of the planet.

The problem is distance. A signal travelling at the speed of light still needs time to go from your dish up to the satellite, down to a ground station, out to the internet, and all the way back. The round trip typically adds around 600 milliseconds of delay before any server even starts working on your request.

For streaming a film, that delay hardly matters once the video starts. For a video call, an online game, or a web page that makes dozens of small requests, it is painful.

## The new way: thousands of satellites, very close

Low Earth orbit (LEO) constellations take the opposite approach. Their satellites fly roughly 500 to 1,200 km up, dozens of times closer than geostationary ones. The shorter distance cuts latency to something comparable with many ground connections, often in the range of a few tens of milliseconds.

But there is a catch. A satellite that low races around the Earth in about an hour and a half, and from any spot on the ground it is visible for only a few minutes. To give continuous service you need **a lot** of satellites, so that a new one rises above the horizon before the current one sets. That is why modern constellations number in the thousands.

## How your dish keeps up

Old satellite dishes were simple curved mirrors pointed at one fixed spot. A LEO terminal has to track satellites that cross the whole sky in minutes, and hand over from one to the next without dropping your connection.

Instead of moving parts, modern terminals use a **phased array antenna**: a flat panel with hundreds of tiny antenna elements. By shifting the timing of the signal across those elements very precisely, the terminal steers its beam electronically, the way a crowd doing a stadium wave makes a pattern travel without anyone leaving their seat.

## Where the data actually goes

A common misconception is that satellite internet replaces the ground network entirely. In most systems today the satellite is a relay:

1. Your terminal sends data up to a satellite overhead.
2. The satellite passes it down to a **gateway**, a ground station connected to fibre.
3. From there it travels the ordinary internet to whatever server you asked for.

Newer satellites add **laser links** between themselves, so data can hop across space from satellite to satellite before coming down near its destination. Light travels faster in a vacuum than in glass fibre, so for very long distances this can even beat a cable.

## The trade-offs nobody puts on the box

Satellite internet is genuinely transformative for remote areas, ships, aircraft and disaster zones. It is not magic, though:

- **Shared capacity:** each satellite serves everyone beneath it. In busy areas, speeds drop at peak times.
- **Weather:** heavy rain and snow can weaken the signal, especially at higher frequencies.
- **A clear view of the sky:** trees and tall buildings can interrupt the connection.
- **Cost:** the terminal and monthly plan are often more expensive than wired broadband where wired broadband exists.

## The bigger questions

Thousands of new satellites raise questions that go beyond your download speed. Astronomers worry about bright streaks across telescope images. Space agencies track an increasingly crowded orbit and the risk of collisions creating debris. And governments debate who controls connectivity that ignores borders.

## So, is it worth it?

If you live in a city with good fibre, probably not yet. If you live somewhere that wired broadband has never reached, low-orbit satellite internet can be the difference between being offline and being part of the modern economy: remote work, online classes, telemedicine, and yes, reading tech news.

The most interesting effect may be competitive. Once a fast connection is possible almost anywhere, ground networks in underserved regions have a reason to improve. Either way, the dish on the roof has finally stopped being the option of last resort.
MD,
            ],
            [
                'slug' => 'small-models-on-device',
                'category' => 'ai',
                'lang' => LangEnum::ENGLISH,
                'cover' => '1677442135703-1787eea5ce01',
                'title' => 'Small Models, Big Impact: Running AI on Your Own Device',
                'excerpt' => 'The biggest models get the headlines, but some of the most useful AI now runs on a laptop or phone, offline and private. What changed, what works today, and how to try it yourself.',
                'body' => <<<'MD'
The AI story of the past few years has been told in giant numbers: more parameters, more data centres, more chips. Yet a quieter trend may matter just as much for everyday software. Models small enough to run on the device in your pocket are getting good enough to be genuinely useful.

This piece explains what makes a model "small", why developers care, and how you can experiment with on-device AI this week.

## What "small" means

A language model is, at heart, a very large table of numbers called parameters. Frontier models have hundreds of billions of them and need racks of specialised hardware. A small model might have one to a few billion parameters. That still sounds huge, but it fits in the memory of a modern laptop, and with some tricks, a phone.

Three techniques make this possible:

- **Distillation:** a large "teacher" model generates examples that train a smaller "student" to imitate its behaviour on the tasks that matter.
- **Quantisation:** storing each parameter with fewer bits (for example 4 instead of 16). The model gets several times smaller with a surprisingly modest drop in quality.
- **Better data:** carefully curated training data lets a small model learn more from less, instead of memorising the noisy web.

## Why run AI locally at all?

If a cloud model is smarter, why bother? Because intelligence is not the only thing users care about.

1. **Privacy:** the text never leaves the device. For health notes, legal drafts or private messages, that is not a nice-to-have.
2. **Latency:** no round trip to a server means instant autocomplete, live transcription and responsive interfaces.
3. **Offline use:** on a plane, in a basement, or in a region with expensive data, the feature still works.
4. **Cost:** every cloud request costs the developer money. A model running on the user's hardware costs nothing per use.

## What small models are good at today

Small models will not write your thesis or reason through a complex proof. But they are already strong at narrow, well-defined jobs:

- Summarising a long email thread or meeting transcript.
- Classifying and routing support tickets.
- Extracting fields such as names, dates and amounts from documents.
- Rewriting text in a different tone or a simpler reading level.
- Suggesting the next words while you type, in many languages.

A useful mental model: use a small local model for the frequent, simple, private tasks, and call a larger cloud model only when the task truly needs it.

## The hardware is catching up

Recent laptops and phones increasingly ship with an **NPU** (neural processing unit), a chip designed for exactly the matrix maths that AI models perform. NPUs run these workloads far more efficiently than a general-purpose CPU, which means less heat and better battery life. Operating systems are exposing these chips to developers through standard APIs, so apps can use them without writing hardware-specific code.

## Try it yourself

You can run a small open model on a reasonably recent laptop today:

```bash
# Install a local model runner, then pull and chat with a small model
ollama pull llama3.2:3b
ollama run llama3.2:3b "Summarise this in two sentences: ..."
```

Most local runners also expose an HTTP endpoint on your machine, so you can call the model from your own code exactly as you would a cloud API, just at `localhost`.

When you experiment, watch three numbers: how much memory the model uses, how many tokens per second it generates, and how often its answers are wrong on your actual task. A smaller model that is right 95% of the time on your specific job beats a bigger one that is slow and expensive.

## The limits to keep in mind

Small models hallucinate more than big ones, and they know less about the world. They are weaker at long, multi-step reasoning and can struggle with languages that had little training data, which still includes many dialects of Arabic. Always test on real examples from your users, not on the demo prompts that look good in a blog post.

## The bigger picture

The future of AI is unlikely to be one giant model in one giant data centre. It looks more like a layered system: tiny models embedded in apps and devices, medium models on local servers, and frontier models in the cloud for the hardest problems. For developers, the skill that matters is knowing which layer each task belongs to.

That is good news. It means useful AI features no longer require a huge budget, only a clear problem and a willingness to measure what actually works.
MD,
            ],
        ];
    }
}
