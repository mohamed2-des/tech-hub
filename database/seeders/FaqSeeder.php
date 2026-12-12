<?php

namespace Database\Seeders;

use App\Models\Faq\Faq;
use Illuminate\Database\Seeder;

/**
 * The questions readers see on the website's FAQ page, in Arabic and English.
 * Safe to run again: each question is matched by its order.
 */
class FaqSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->questions() as $order => [$question, $answer]) {
            Faq::updateOrCreate(
                ['order' => $order + 1],
                ['question' => $question, 'answer' => $answer, 'is_active' => true],
            );
        }
    }

    /**
     * @return array<int, array{0: array<string, string>, 1: array<string, string>}>
     */
    private function questions(): array
    {
        return [
            [
                ['ar' => 'ما هو Tech Hub؟', 'en' => 'What is Tech Hub?'],
                ['ar' => 'Tech Hub صحيفة تقنية بالعربية: نجمع أهم الأخبار من مصادر موثوقة في صفحة واحدة هادئة، ويكتب فريقنا مقالات أطول تشرح ما وراء الخبر.', 'en' => 'Tech Hub is a tech newspaper in Arabic: we bring the most important news from trusted sources into one calm page, and our team writes longer pieces that explain the story behind the news.'],
            ],
            [
                ['ar' => 'من أين تأتي المقالات؟', 'en' => 'Where do the articles come from?'],
                ['ar' => 'من مصادر تقنية نتابعها ونثق بها بالعربية والإنجليزية، ويظهر مع كل خبر اسم مصدره ورابط الأصل. ومقالات «فريق Tech Hub» يكتبها فريقنا.', 'en' => 'From tech sources in Arabic and English that we follow and trust; every story shows its source and a link to the original. Articles signed "Tech Hub team" are written by us.'],
            ],
            [
                ['ar' => 'هل أحتاج حسابًا لأقرأ؟', 'en' => 'Do I need an account to read?'],
                ['ar' => 'لا، القراءة والبحث متاحان للجميع. الحساب المجاني يتيح لك الإعجاب والتعليق وحفظ المقالات في «مكتبتي»، وتبويب «لك» المبني على اهتماماتك.', 'en' => 'No, reading and search are open to everyone. A free account lets you like, comment, save articles to My Library, and get the "For you" tab built from your interests.'],
            ],
            [
                ['ar' => 'كيف أقرأ بدون إنترنت؟', 'en' => 'How do I read offline?'],
                ['ar' => 'احفظ المقال بأيقونة الحفظ، فتُحفظ نسخة منه على جهازك (آخر 50 مقالًا). ويمكنك تثبيت الموقع كتطبيق من المتصفح، ثم فتح «مكتبتي» في أي وقت.', 'en' => 'Save an article with the bookmark icon and a copy is kept on your device (your latest 50 saves). You can also install the site as an app from your browser and open My Library any time.'],
            ],
            [
                ['ar' => 'كيف أغيّر لغة الموقع أو اهتماماتي؟', 'en' => 'How do I change the language or my interests?'],
                ['ar' => 'زر اللغة في أعلى الصفحة يبدّل بين العربية والإنجليزية، وتُغيّر اهتماماتك من صفحة «حسابي».', 'en' => 'The language button at the top of the page switches between Arabic and English, and you can change your interests from your account page.'],
            ],
            [
                ['ar' => 'كيف أبلّغ عن تعليق مسيء؟', 'en' => 'How do I report an abusive comment?'],
                ['ar' => 'اضغط على أيقونة العلم بجانب التعليق واختر السبب، وسيراجعه فريق الإشراف.', 'en' => 'Press the flag icon next to the comment and choose a reason; our moderators will review it.'],
            ],
            [
                ['ar' => 'كيف أتواصل مع الفريق؟', 'en' => 'How do I contact the team?'],
                ['ar' => 'من صفحة «تواصل معنا»: اكتب رسالتك وبريدك الإلكتروني، وسنرد عليك في أقرب وقت.', 'en' => 'Through the contact page: write your message and your email, and we will get back to you soon.'],
            ],
        ];
    }
}
