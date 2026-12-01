<?php

namespace App\Domain\Web\Share\Services\V1;

use App\Enums\Shared\LangEnum;
use App\Models\Article\ArticleRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;

/** What link-preview bots need for a shared article, in the article's own language. */
class ShareService
{
    private const DESCRIPTION_LENGTH = 200;

    public function __construct(private ArticleRepository $articleRepository) {}

    /** @return array<string, string|null>|null null when the article is missing or hidden */
    public function preview(string $slug): ?array
    {
        try {
            $article = $this->articleRepository->webFindBySlug($slug);
        } catch (ModelNotFoundException) {
            return null;
        }

        $locale = LangEnum::fromValue((int) $article->lang)->toString();
        $text = fn (string $field) => $article->getTranslation($field, $locale, false) ?: $article->getTranslation($field, $locale === 'ar' ? 'en' : 'ar', false);

        return [
            'locale' => $locale,
            'title' => (string) $text('title'),
            'description' => Str::limit(trim(preg_replace('/\s+/u', ' ', (string) $text('excerpt'))), self::DESCRIPTION_LENGTH),
            'image' => $article->cover_url ?: null,
            'url' => $this->frontendArticleUrl($slug),
            'published_at' => $article->published_at?->toIso8601String(),
        ];
    }

    public function frontendArticleUrl(string $slug): string
    {
        return rtrim(config('app.frontend_url'), '/').'/articles/'.rawurlencode($slug);
    }

    public function frontendHomeUrl(): string
    {
        return rtrim(config('app.frontend_url'), '/').'/';
    }
}
