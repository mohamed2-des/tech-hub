<?php

namespace Database\Seeders;

use App\Enums\Shared\LangEnum;

/** The demo articles' text, kept apart from the seeding logic in DemoContentSeeder. */
final class DemoArticles
{
    public static function all(): array
    {
        return [
            [
                'slug' => 'ai-agents-explained-ar',
                'category' => 'ai',
                'lang' => LangEnum::ARABIC,
                'featured' => true,
                'cover' => '1677442136019-21780ecad995',
                'title' => 'وكلاء الذكاء الاصطناعي: من المحادثة إلى تنفيذ المهام',
                'excerpt' => 'لم يعد النموذج اللغوي يكتفي بالإجابة عن الأسئلة؛ أصبح يخطط وينفّذ ويستخدم الأدوات. ما الذي تغيّر، وأين تقف حدود هذه الأنظمة اليوم؟',
                'body' => <<<'MD'
خلال عامين فقط انتقلت النماذج اللغوية من نافذة محادثة إلى ما يُعرف اليوم بـ«الوكلاء»: أنظمة تستقبل هدفًا، فتقسّمه إلى خطوات، وتستدعي أدوات خارجية مثل البحث والبرمجة والجداول، ثم تراجع نتيجتها قبل أن تسلّمها لك.

## كيف يعمل الوكيل؟

الفكرة الأساسية حلقة بسيطة تتكرر: **فكّر، نفّذ، لاحظ**. يقرأ الوكيل المهمة، يختار أداة، يقرأ ما أعادته الأداة، ثم يقرر الخطوة التالية. الجديد ليس الحلقة نفسها بل جودة القرار في كل خطوة.

- **التخطيط:** تقسيم الهدف الكبير إلى مهام صغيرة قابلة للتحقق.
- **استخدام الأدوات:** تشغيل كود، قراءة ملفات، الاتصال بواجهات برمجية.
- **الذاكرة:** الاحتفاظ بما تعلّمه خلال المهمة حتى لا يكرر أخطاءه.

## أين ينجح وأين يتعثر؟

ينجح الوكلاء في المهام ذات النتيجة القابلة للقياس: إصلاح اختبار فاشل، تلخيص مجموعة مستندات، تحويل بيانات من صيغة إلى أخرى. ويتعثرون حين يكون «النجاح» غامضًا أو حين تتطلب المهمة صلاحيات حساسة.

## ماذا يعني ذلك للمطور العربي؟

الفرصة الحقيقية ليست في بناء نموذج جديد، بل في بناء **أدوات جيدة** يستخدمها الوكيل: واجهة برمجية واضحة، رسائل خطأ مفهومة، وبيانات منظمة. من يتقن ذلك سيجد لنفسه مكانًا في الموجة القادمة.
MD,
            ],
            [
                'slug' => 'rag-in-practice',
                'category' => 'ai',
                'lang' => LangEnum::ENGLISH,
                'cover' => '1485827404703-89b55fcc595e',
                'title' => 'RAG in Practice: Why Retrieval Matters More Than the Model',
                'excerpt' => 'Most retrieval-augmented apps fail at the retrieval step, not the generation step. Here is a checklist that fixes the usual suspects.',
                'body' => <<<'MD'
Retrieval-augmented generation sounds simple: find the right documents, hand them to the model, get a grounded answer. In practice most teams discover that the model was never the bottleneck.

## Chunking is a product decision

Split documents where a human would. A heading and its paragraphs belong together; a table should never be cut in half. Fixed 500-token windows are a starting point, not an answer.

## Measure retrieval on its own

Before you judge answers, judge what was retrieved:

- Build a set of 50 real questions with the passage that answers each one.
- Track how often that passage lands in the top five results.
- Only then tune prompts.

## Hybrid search wins

Keyword search catches exact names, error codes and IDs that embeddings blur together. Combining both and re-ranking the merged list is the single change that helped us most.

Get retrieval right and a smaller, cheaper model will often do the rest.
MD,
            ],
            [
                'slug' => 'arabic-llms-ar',
                'category' => 'ai',
                'lang' => LangEnum::ARABIC,
                'cover' => '1451187580459-43490279c0fa',
                'title' => 'النماذج اللغوية والعربية: أين وصلنا؟',
                'excerpt' => 'تحسّن فهم النماذج للعربية الفصحى كثيرًا، لكن اللهجات والمصطلحات التقنية ما زالت تحديًا. نظرة على الوضع الحالي وما يحتاجه المحتوى العربي.',
                'body' => <<<'MD'
قبل سنوات قليلة كانت الإجابات العربية من النماذج اللغوية ترجمة حرفية ركيكة. اليوم تكتب النماذج الكبرى نصوصًا فصيحة سليمة في أغلب الأحيان، لكن الصورة ليست وردية بالكامل.

## ما الذي تحسّن؟

- فهم السياق في الفصحى المعاصرة.
- الالتزام بالتشكيل حين يُطلب.
- التعامل مع النصوص المختلطة بين العربية والإنجليزية.

## ما الذي ما زال صعبًا؟

**اللهجات** هي التحدي الأكبر؛ فالبيانات المكتوبة باللهجات قليلة ومتناثرة. كذلك **المصطلح التقني**: هل نقول «حاوية» أم «كونتينر»؟ النماذج تتردد كما نتردد نحن.

## دورنا كصنّاع محتوى

كل مقال تقني عربي جيد يُنشر على الويب يصبح جزءًا من بيانات الجيل القادم من النماذج. الكتابة بعربية واضحة ودقيقة ليست ترفًا، بل استثمار في أدوات سنستخدمها جميعًا.
MD,
            ],
            [
                'slug' => 'clean-laravel-architecture-ar',
                'category' => 'programming',
                'lang' => LangEnum::ARABIC,
                'featured' => true,
                'cover' => '1555066931-4365d14bab8c',
                'title' => 'تنظيم مشروع Laravel كبير: طبقات واضحة بدل الفوضى',
                'excerpt' => 'حين يكبر المشروع تتحول وحدات التحكم إلى ملفات من ألف سطر. هكذا نقسّم الكود إلى طبقات يسهل اختبارها وفهمها.',
                'body' => <<<'MD'
يبدأ كل مشروع Laravel نظيفًا، ثم تتراكم المنطق داخل وحدات التحكم حتى يصبح تعديل سطر واحد مخاطرة. الحل ليس إطار عمل جديدًا، بل **حدود واضحة** بين المسؤوليات.

## الطبقات التي نستخدمها

1. **Controller:** يستقبل الطلب ويعيد الاستجابة فقط.
2. **Form Request:** يتحقق من المدخلات.
3. **DTO:** ينقل البيانات بشكل مكتوب النوع.
4. **Service:** يحتوي منطق العمل.
5. **Repository:** يتعامل مع قاعدة البيانات.

## لماذا كل هذا؟

لأن كل طبقة يمكن اختبارها وحدها. حين تفشل عملية التسجيل تعرف فورًا أين تبحث: هل رفض الـ Request البيانات؟ أم أن الـ Service اتخذت قرارًا خاطئًا؟

## نصيحة عملية

لا تبدأ بكل الطبقات في مشروع صغير. أضفها حين تشعر بالألم، ووحّد الشكل بين الوحدات المتشابهة حتى يجد أي عضو في الفريق طريقه بسرعة.
MD,
            ],
            [
                'slug' => 'react-server-state',
                'category' => 'programming',
                'lang' => LangEnum::ENGLISH,
                'cover' => '1461749280684-dccba630e2f6',
                'title' => 'Stop Putting Server Data in Global State',
                'excerpt' => 'A query cache already solves loading, caching and invalidation. Treat server data as a cache, not as state you own.',
                'body' => <<<'MD'
Many React apps still copy API responses into a global store, then spend months writing code to keep that copy fresh. There is a better split.

## Two kinds of state

- **Client state:** what the user is doing right now — an open menu, a draft.
- **Server state:** data that lives elsewhere and that you only borrow.

Server state needs caching, deduplication, background refresh and invalidation. A query library gives you all of that for free.

## Optimistic updates without fear

When a reader likes an article, update every cached copy immediately, remember the snapshot, and roll back if the request fails. Users see an instant response and the data stays honest.

## The result

Our components shrank, loading spinners became consistent, and a whole class of "stale data" bugs disappeared.
MD,
            ],
            [
                'slug' => 'git-habits-ar',
                'category' => 'programming',
                'lang' => LangEnum::ARABIC,
                'cover' => '1517694712202-14dd9538aa97',
                'title' => 'سبع عادات في Git توفّر على فريقك ساعات',
                'excerpt' => 'رسائل واضحة، فروع قصيرة العمر، ومراجعة قبل الدمج. عادات بسيطة تجعل تاريخ المشروع مرجعًا لا لغزًا.',
                'body' => <<<'MD'
تاريخ Git الجيد يشبه دفتر ملاحظات الفريق: تعود إليه بعد شهور فتفهم لماذا تغيّر كل شيء.

## العادات السبع

1. **رسالة تشرح السبب** لا ما تغيّر فقط.
2. **فرع لكل مهمة** يعيش أيامًا لا أسابيع.
3. **تغييرات صغيرة** يسهل مراجعتها.
4. **لا ترفع أسرارًا** وتأكد من ملف `.gitignore` مبكرًا.
5. **اسحب قبل أن تبدأ** لتقليل التعارضات.
6. **راجع الفرق بنفسك** قبل أن تطلب المراجعة.
7. **لا تعدّل التاريخ المشترك** بعد رفعه.

## الخلاصة

لا تحتاج أدوات معقدة؛ تحتاج اتفاقًا بسيطًا يلتزم به الجميع.
MD,
            ],
            [
                'slug' => 'phishing-2026-ar',
                'category' => 'security',
                'lang' => LangEnum::ARABIC,
                'cover' => '1550751827-4bd374c3f58b',
                'title' => 'التصيد الاحتيالي في 2026: رسائل أذكى وطرق حماية أبسط',
                'excerpt' => 'صارت رسائل التصيد بلا أخطاء إملائية ومكتوبة بلهجتك. لكن الدفاع ما زال يعتمد على عادات قليلة يستطيع الجميع تطبيقها.',
                'body' => <<<'MD'
كانت الأخطاء اللغوية علامة سهلة على الرسائل الاحتيالية. اليوم تكتب أدوات الذكاء الاصطناعي رسائل متقنة تخاطبك باسمك وتذكر مديرك ومشروعك.

## علامات ما زالت تنفع

- **الاستعجال:** «خلال ساعة وإلا يُغلق حسابك».
- **رابط لا يطابق الجهة:** مرّر المؤشر قبل الضغط.
- **طلب غير معتاد:** تحويل مالي أو رمز تحقق.

## خطوات حماية فعلية

1. فعّل **التحقق بخطوتين**، ويفضل بمفاتيح الأمان أو التطبيق لا الرسائل النصية.
2. استخدم **مدير كلمات مرور**؛ فهو لن يملأ بياناتك في موقع مزيف.
3. تحقّق من أي طلب مالي **عبر قناة ثانية** كمكالمة هاتفية.

الأمان ليس منتجًا تشتريه، بل عادة يومية.
MD,
            ],
            [
                'slug' => 'passkeys-for-developers',
                'category' => 'security',
                'lang' => LangEnum::ENGLISH,
                'cover' => '1563986768609-322da13575f3',
                'title' => 'Passkeys for Web Developers: A Practical Start',
                'excerpt' => 'Passkeys remove passwords from the equation entirely. What changes in your sign-in flow, and what stays the same.',
                'body' => <<<'MD'
Passkeys replace the shared secret with a key pair: the private key never leaves the user's device, and the server only stores a public key. There is nothing to phish and nothing useful to leak.

## What changes for you

- Registration creates a credential bound to your domain.
- Sign-in becomes a signed challenge instead of a password check.
- Account recovery needs real thought — offer a second passkey or a verified email.

## Roll it out gradually

Keep email and password, add "Create a passkey" after sign-in, and measure adoption. Users who try it rarely go back.

## Common pitfalls

Test on every platform you support, store multiple credentials per user, and never tie a passkey to a single device without a recovery path.
MD,
            ],
            [
                'slug' => 'smartphones-midrange-ar',
                'category' => 'devices',
                'lang' => LangEnum::ARABIC,
                'cover' => '1511707171634-5f897ff02aa9',
                'title' => 'هواتف الفئة المتوسطة تسحب البساط من الهواتف الرائدة',
                'excerpt' => 'كاميرات ممتازة وشاشات سريعة وبطاريات تدوم يومين بنصف السعر. هل ما زال الهاتف الرائد يستحق ثمنه؟',
                'body' => <<<'MD'
الفرق بين الهاتف الرائد والمتوسط يضيق كل عام. الشاشات بتردد 120 هرتز أصبحت معيارًا، والبطاريات الكبيرة والشحن السريع لم تعد ميزة حصرية.

## أين ما زال الفرق واضحًا؟

- **التصوير الليلي والتقريب البصري.**
- **مدة التحديثات:** بعض الشركات تقدم سبع سنوات للرائد فقط.
- **المعالج** في الألعاب الثقيلة.

## لمن يناسب الهاتف المتوسط؟

لمعظمنا. إن كان استخدامك تواصلًا وتصفحًا وتصويرًا يوميًا، فالفرق لن تلاحظه، والمال الذي توفره يشتري سماعات جيدة وحماية للشاشة.

## نصيحة الشراء

انظر إلى سياسة التحديثات قبل المواصفات؛ فهاتف يتلقى تحديثات أمنية أربع سنوات أفضل من هاتف أسرع يتوقف بعد عامين.
MD,
            ],
            [
                'slug' => 'laptop-for-students',
                'category' => 'devices',
                'lang' => LangEnum::ENGLISH,
                'cover' => '1531297484001-80022131f5a1',
                'title' => 'Choosing a Laptop for a Computer Science Degree',
                'excerpt' => 'RAM matters more than the processor, battery more than the screen. A short guide for students on a budget.',
                'body' => <<<'MD'
You do not need a gaming laptop to study computer science. You need a machine that compiles, runs a few containers and survives a full day of lectures.

## Priorities, in order

1. **16 GB of RAM** — Docker, an IDE and a browser eat memory fast.
2. **An SSD** of at least 512 GB.
3. **Battery life** of eight hours or more.
4. **A good keyboard** — you will type for years.

## What you can skip

A dedicated GPU, unless you plan to train models locally; a 4K screen; RGB anything.

Buy last year's model, spend the difference on a backup drive, and you are set for four years.
MD,
            ],
            [
                'slug' => 'egypt-startups-funding-ar',
                'category' => 'startups',
                'lang' => LangEnum::ARABIC,
                'cover' => '1559136555-9303baea8ebd',
                'title' => 'الشركات الناشئة العربية: كيف تقنع أول مستثمر؟',
                'excerpt' => 'المستثمر في المرحلة الأولى لا يشتري منتجًا بل فريقًا ومشكلة حقيقية. ما الذي يجب أن يحتويه عرضك الأول؟',
                'body' => <<<'MD'
في الجولة الأولى لا يوجد لديك أرقام كثيرة لتعرضها، لذلك يبحث المستثمر عن ثلاثة أشياء: مشكلة مؤلمة، فريق قادر، ودليل صغير على أن الناس يريدون الحل.

## هيكل عرض مختصر

- **المشكلة** في جملة واحدة يفهمها أي شخص.
- **الحل** وما الذي يجعله أفضل من البدائل.
- **الدليل:** مستخدمون تجريبيون، قائمة انتظار، أو عقد أول.
- **الفريق:** لماذا أنتم بالذات؟
- **المطلوب:** المبلغ وما الذي سيحققه خلال 18 شهرًا.

## أخطاء شائعة

المبالغة في حجم السوق، وإخفاء المنافسين، وعرض شرائح كثيرة. عشر شرائح واضحة تكفي.
MD,
            ],
            [
                'slug' => 'saas-pricing-lessons',
                'category' => 'startups',
                'lang' => LangEnum::ENGLISH,
                'cover' => '1504639725590-34d0984388bd',
                'title' => 'Five Pricing Lessons from Our First SaaS Year',
                'excerpt' => 'We priced too low, offered too many plans and hid the annual option. What we changed and what happened next.',
                'body' => <<<'MD'
Pricing felt like a detail we could fix later. It turned out to shape who signed up, who churned and how we spent our time.

## What we learned

1. **Charge from day one.** Free users gave us opinions; paying users gave us priorities.
2. **Three plans, not five.** Choice paralysis is real.
3. **Price on value, not cost.** Our hosting bill was irrelevant to customers.
4. **Make annual billing visible.** It doubled our cash runway.
5. **Raise prices for new customers** and keep early adopters on their plan.

## The outcome

Fewer sign-ups, higher revenue, and a support inbox we could actually keep up with.
MD,
            ],
            [
                'slug' => 'pwa-offline-reading-ar',
                'category' => 'programming',
                'lang' => LangEnum::ARABIC,
                'cover' => '1498050108023-c5249f4df085',
                'title' => 'تطبيقات الويب التقدمية: القراءة بدون إنترنت خطوة بخطوة',
                'excerpt' => 'كيف يحفظ الموقع مقالاتك المفضلة على جهازك لتقرأها في المترو بلا اتصال؟ شرح مبسط لـ Service Worker وIndexedDB.',
                'body' => <<<'MD'
تطبيق الويب التقدمي (PWA) هو موقع عادي يتصرف كتطبيق: يُثبت على الشاشة الرئيسية ويعمل دون اتصال.

## المكونات الثلاثة

- **Manifest:** الاسم والأيقونة والألوان.
- **Service Worker:** وسيط بين الصفحة والشبكة يقرر ما يُحفظ وما يُطلب.
- **IndexedDB:** قاعدة بيانات صغيرة داخل المتصفح لحفظ المحتوى.

## ما الذي نحفظه؟

ليس كل شيء. نحفظ هيكل التطبيق والخطوط، ثم **المقالات التي حفظها القارئ فقط**. هكذا لا نملأ جهازه ببيانات لا يحتاجها.

## اختبر قبل أن تفترض

افتح أدوات المطور، اختر وضع Offline، وجرّب فتح مقال محفوظ. إن ظهر، فقد نجحت.
MD,
            ],
            [
                'slug' => 'ransomware-backups',
                'category' => 'security',
                'lang' => LangEnum::ENGLISH,
                'cover' => '1526374965328-7f61d4dc18c5',
                'title' => 'Ransomware Starts with Your Backups',
                'excerpt' => 'Attackers now hunt for backups before they encrypt anything. The 3-2-1-1 rule and why the last "1" matters.',
                'body' => <<<'MD'
Modern ransomware crews spend days inside a network before striking, and one of their first targets is the backup server. If they can delete your restore points, you will pay.

## The 3-2-1-1 rule

- **3** copies of your data
- on **2** different media
- **1** off-site
- **1** immutable or offline

## Test restores, not backups

A backup you have never restored is a hope, not a plan. Schedule a restore drill every quarter and time it.

## Small teams can do this too

Object storage with object lock, a separate account for backups, and MFA on everything get you most of the way for very little money.
MD,
            ],
            [
                'slug' => 'chips-race-ar',
                'category' => 'devices',
                'lang' => LangEnum::ARABIC,
                'cover' => '1518770660439-4636190af475',
                'title' => 'سباق الرقائق: لماذا أصبحت المعالجات قضية عالمية؟',
                'excerpt' => 'من الهاتف إلى مراكز البيانات، كل شيء يعتمد على رقائق تُصنع في مصانع قليلة جدًا. ماذا يعني ذلك لأسعار الأجهزة؟',
                'body' => <<<'MD'
تُصنع أغلب الرقائق المتقدمة في العالم داخل عدد محدود من المصانع. هذا التركيز جعل أي اضطراب، من جائحة إلى توتر سياسي، يظهر فورًا في أسعار الهواتف والسيارات.

## لماذا يصعب بناء مصنع جديد؟

- تكلفة تتجاوز عشرات المليارات.
- آلات طباعة ضوئية تنتجها شركة واحدة تقريبًا.
- خبرات بشرية تحتاج سنوات لبنائها.

## أثر الذكاء الاصطناعي

الطلب على معالجات تدريب النماذج ضاعف الضغط على خطوط الإنتاج، فارتفعت أسعار بطاقات الرسوميات حتى للاستخدام المنزلي.

## ماذا نتوقع؟

مصانع جديدة في قارات مختلفة خلال السنوات القادمة، لكن الأسعار لن تنخفض بسرعة. الاستثمار في جهاز يدوم طويلًا قرار ذكي الآن.
MD,
            ],
            [
                'slug' => 'remote-first-startup-ar',
                'category' => 'startups',
                'lang' => LangEnum::ARABIC,
                'cover' => null,
                'title' => 'العمل عن بُعد في الشركات الناشئة: قواعد تجعل الفريق متماسكًا',
                'excerpt' => 'الكتابة قبل الاجتماع، وساعات تداخل ثابتة، ومكان واحد للقرارات. دروس من فرق عربية تعمل من أكثر من دولة.',
                'body' => <<<'MD'
العمل عن بُعد يمنح الشركة الناشئة فرصة توظيف أفضل الكفاءات أينما كانت، لكنه يكشف أي ضعف في التواصل.

## قواعد نجحت معنا

1. **اكتب أولًا:** كل قرار مهم يبدأ بمستند قصير.
2. **ساعات تداخل:** ثلاث ساعات يوميًا يتواجد فيها الجميع.
3. **مكان واحد للحقيقة:** المهام والقرارات في أداة واحدة.
4. **لقاء حضوري** مرة أو مرتين في السنة.

## ما الذي لا ينجح؟

نقل المكتب كما هو إلى مكالمات فيديو طوال اليوم. الفريق البعيد يحتاج وقتًا متصلًا للتركيز، لا اجتماعات أكثر.
MD,
            ],
        ];
    }
}
