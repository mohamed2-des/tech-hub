<?php

namespace Database\Seeders;

use App\Enums\Article\ArticleSourceEnum;
use App\Enums\Comment\CommentReportReasonEnum;
use App\Enums\Comment\CommentReportStatusEnum;
use App\Enums\Shared\LangEnum;
use App\Models\Article\Article;
use App\Models\ArticleCategory\ArticleCategory;
use App\Models\Comment\Comment;
use App\Models\CommentReport\CommentReport;
use App\Models\User\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

/**
 * Demo content for presentations: tracks, team-written articles (short pieces and long reads) in Arabic and English, readers,
 * likes, saves, comments with replies and a few pending reports.
 *
 * Additive and safe to run again: rows are matched by slug / email, so nothing is duplicated
 * and nothing outside the demo set is touched.
 *
 *   php artisan db:seed --class=DemoContentSeeder
 */
class DemoContentSeeder extends Seeder
{
    private const READER_DOMAIN = 'demo.techhub.test';

    public function run(): void
    {
        mt_srand(2026);

        $categories = $this->categories();
        $readers = $this->readers($categories);
        $articles = $this->articles($categories);

        $this->engagement($articles, $readers);
        $this->comments($articles, $readers);
    }

    /** @return array<string, ArticleCategory> */
    private function categories(): array
    {
        $rows = [
            'ai' => ['ar' => 'الذكاء الاصطناعي', 'en' => 'AI'],
            'programming' => ['ar' => 'البرمجة', 'en' => 'Programming'],
            'security' => ['ar' => 'الأمن السيبراني', 'en' => 'Security'],
            'devices' => ['ar' => 'الهواتف والأجهزة', 'en' => 'Devices'],
            'startups' => ['ar' => 'الشركات الناشئة', 'en' => 'Startups'],
        ];

        $categories = [];
        $order = 2;
        foreach ($rows as $slug => $name) {
            $categories[$slug] = ArticleCategory::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'order' => $order++, 'is_active' => true],
            );
        }

        return $categories;
    }

    /** @param array<string, ArticleCategory> $categories */
    private function readers(array $categories): Collection
    {
        $people = [
            ['أحمد سامي', 'ahmed', LangEnum::ARABIC, ['ai', 'programming']],
            ['منة الله خالد', 'menna', LangEnum::ARABIC, ['security', 'programming']],
            ['يوسف عادل', 'youssef', LangEnum::ARABIC, ['devices', 'startups']],
            ['سارة محمود', 'sara', LangEnum::ARABIC, ['ai', 'startups']],
            ['عمر حسن', 'omar', LangEnum::ARABIC, ['programming']],
            ['نور الهدى', 'nour', LangEnum::ARABIC, ['ai', 'devices']],
            ['Karim Fawzy', 'karim', LangEnum::ENGLISH, ['security', 'ai']],
            ['Laila Mansour', 'laila', LangEnum::ENGLISH, ['startups', 'programming']],
            ['Hassan Ali', 'hassan', LangEnum::ENGLISH, ['devices']],
            ['Mariam Tarek', 'mariam', LangEnum::ENGLISH, ['ai', 'security', 'programming']],
        ];

        return collect($people)->map(function (array $person) use ($categories) {
            [$name, $handle, $lang, $interests] = $person;
            $user = User::updateOrCreate(
                ['email' => "{$handle}@".self::READER_DOMAIN],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'lang' => $lang->value,
                    'is_active' => true,
                    'email_verified_at' => now()->subWeeks(3),
                ],
            );
            $user->interests()->sync(collect($interests)->map(fn ($slug) => $categories[$slug]->id)->all());

            return $user;
        });
    }

    /** @param array<string, ArticleCategory> $categories */
    private function articles(array $categories): Collection
    {
        // Long reads first: they are the newest and fill the top of the front page
        return collect([...DemoLongReads::all(), ...DemoArticles::all()])->values()->map(function (array $a, int $i) use ($categories) {
            $text = fn (string $value) => ['ar' => $value, 'en' => $value];

            return Article::updateOrCreate(
                ['slug' => $a['slug']],
                [
                    'title' => $text($a['title']),
                    'excerpt' => $text($a['excerpt']),
                    'body' => $text(trim($a['body'])),
                    'article_category_id' => $categories[$a['category']]->id,
                    'source' => ArticleSourceEnum::MANUAL->value,
                    'lang' => $a['lang']->value,
                    'image_url' => $a['cover'] ? 'https://images.unsplash.com/photo-'.$a['cover'].'?auto=format&fit=crop&w=1600&q=80' : null,
                    'is_featured' => $a['featured'] ?? false,
                    'is_active' => true,
                    // Spread over the last two weeks, newest first in the list order
                    'published_at' => now()->subHours(6 + $i * 19),
                ],
            );
        });
    }

    private function engagement(Collection $articles, Collection $readers): void
    {
        $articles->each(function (Article $article, int $i) use ($readers) {
            // Earlier (featured, popular) articles get more likes, so the ranking has a shape
            $likes = max(1, min($readers->count(), 9 - intdiv($i, 2) + mt_rand(-1, 1)));
            $article->likers()->syncWithoutDetaching($readers->shuffle()->take($likes)->pluck('id')->all());

            $saves = mt_rand(0, 4);
            $article->savers()->syncWithoutDetaching($readers->shuffle()->take($saves)->pluck('id')->all());
        });
    }

    private function comments(Collection $articles, Collection $readers): void
    {
        $ar = [
            'مقال ممتاز ومبسّط، شكرًا على الشرح.',
            'كنت محتاج بالظبط النقطة دي، ياريت جزء تاني بتفاصيل أكتر.',
            'هل فيه مصادر نقدر نرجع لها للتعمق في الموضوع؟',
            'جربت الكلام ده في مشروع التخرج وفعلًا فرق معايا.',
            'أختلف معاك في نقطة التكلفة، في السوق المحلي الوضع مختلف شوية.',
            'أسلوب الكتابة جميل وسهل، استمروا.',
        ];
        $arReplies = [
            'عندك حق، وأنا كمان لاحظت نفس الحاجة.',
            'في توثيق رسمي كويس جدًا، ابحث عنه في موقعهم.',
            'شكرًا على رأيك، هنكتب جزء تاني قريب.',
        ];
        $en = [
            'Great write-up, clear and to the point.',
            'Would love a follow-up with benchmarks.',
            'We hit exactly this problem last month — the checklist helps.',
            'Not sure I agree on the cost part, but the reasoning is solid.',
            'Bookmarked. Sharing this with my team.',
        ];
        $enReplies = [
            'Same here, the second point saved us a lot of time.',
            'Benchmarks would be great, +1.',
            'Thanks! A follow-up is on the way.',
        ];
        $spam = 'اربح ١٠٠٠ دولار يوميًا من البيت!! ادخل الرابط في البروفايل';

        $articles->each(function (Article $article, int $i) use ($readers, $ar, $arReplies, $en, $enReplies) {
            // Re-running the seeder should not stack more comments; articles added later still get theirs
            if ($article->comments()->whereIn('user_id', $readers->pluck('id'))->exists()) {
                return;
            }

            $arabic = $article->lang === LangEnum::ARABIC->value;
            $pool = $arabic ? $ar : $en;
            $replies = $arabic ? $arReplies : $enReplies;
            $count = max(0, 4 - intdiv($i, 4) + mt_rand(-1, 1));

            foreach (collect($pool)->shuffle()->take($count) as $n => $body) {
                $author = $readers->random();
                $comment = $article->comments()->create(['user_id' => $author->id, 'body' => $body]);
                $this->backdate($comment, $article, $n * 3 + 2);

                if (mt_rand(0, 2) === 0) {
                    $reply = $article->comments()->create([
                        'user_id' => $readers->where('id', '!=', $author->id)->random()->id,
                        'parent_id' => $comment->id,
                        'body' => $replies[array_rand($replies)],
                    ]);
                    $this->backdate($reply, $article, $n * 3 + 4);
                }
            }
        });

        // Two pending reports so the moderation queue has something to review
        $target = $articles->first();
        if (! $target->comments()->where('body', $spam)->exists()) {
            $spammer = $readers->last();
            $comment = $target->comments()->create(['user_id' => $spammer->id, 'body' => $spam]);
            foreach ($readers->take(2) as $n => $reporter) {
                CommentReport::create([
                    'comment_id' => $comment->id,
                    'user_id' => $reporter->id,
                    'reason' => $n === 0 ? CommentReportReasonEnum::SPAM->value : CommentReportReasonEnum::MISLEADING->value,
                    'status' => CommentReportStatusEnum::PENDING->value,
                ]);
            }
        }
    }

    /** Comments appear a few hours after the article, never in the future. */
    private function backdate(Comment $comment, Article $article, int $hours): void
    {
        $at = $article->published_at->copy()->addHours($hours);
        if ($at->isFuture()) {
            $at = now()->subMinutes(mt_rand(5, 120));
        }
        $comment->timestamps = false;
        $comment->forceFill(['created_at' => $at, 'updated_at' => $at])->save();
    }
}
