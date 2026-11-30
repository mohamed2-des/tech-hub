<?php

namespace App\Domain\Web\Articles\Services\V1;

use App\Enums\Article\ArticleSourceEnum;
use App\Enums\RssFeed\RssSyncStatusEnum;
use App\Enums\Shared\LangEnum;
use App\Models\Article\ArticleRepository;
use App\Models\RssFeed\RssFeed;
use App\Models\RssFeed\RssFeedRepository;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use SimpleXMLElement;
use Throwable;

/**
 * Imports items from an RSS 2.0 or Atom feed as articles.
 * Only title, summary, image, date and the original link are stored; the full text
 * stays with the publisher (copyright), and the web shows a "read at source" link.
 */
class RssImportService
{
    private const MAX_ITEMS_PER_RUN = 20;

    private const EXCERPT_LENGTH = 280;

    private const MEDIA_NS = 'http://search.yahoo.com/mrss/';

    private const ERROR_LENGTH = 1000;

    public function __construct(
        private ArticleRepository $articleRepository,
        private RssFeedRepository $feedRepository,
    ) {}

    /**
     * Imports the feed and records the outcome on it, so the dashboard shows each source's health.
     *
     * @return int number of new articles created
     */
    public function import(RssFeed $feed): int
    {
        try {
            $created = $this->importItems($feed);
        } catch (Throwable $e) {
            $this->feedRepository->adminUpdate($feed, [
                'last_fetched_at' => now(),
                'last_sync_status' => RssSyncStatusEnum::FAILED->value,
                'last_sync_error' => Str::limit($e->getMessage(), self::ERROR_LENGTH),
            ]);

            throw $e;
        }

        $this->feedRepository->adminUpdate($feed, [
            'last_fetched_at' => now(),
            'last_sync_status' => RssSyncStatusEnum::SUCCESS->value,
            'last_sync_error' => null,
            'last_imported_count' => $created,
        ]);

        return $created;
    }

    private function importItems(RssFeed $feed): int
    {
        $xml = $this->fetch($feed->url);
        $locale = LangEnum::fromValue((int) $feed->lang)->toString();
        $created = 0;

        foreach (array_slice($this->items($xml), 0, self::MAX_ITEMS_PER_RUN) as $item) {
            if ($item['link'] === '' || $item['title'] === '') {
                continue;
            }
            if ($this->articleRepository->existsBySourceUrl($item['link'])) {
                continue;
            }

            try {
                $this->articleRepository->adminCreate([
                    'title' => [$locale => $item['title']],
                    'excerpt' => [$locale => $item['excerpt']],
                    'slug' => $this->uniqueSlug($item['title'], $item['link']),
                    'article_category_id' => $feed->article_category_id,
                    'rss_feed_id' => $feed->id,
                    'source' => ArticleSourceEnum::RSS->value,
                    'source_name' => $feed->name,
                    'source_url' => $item['link'],
                    'image_url' => $item['image'],
                    'lang' => (int) $feed->lang,
                    'is_featured' => false,
                    'is_active' => true,
                    'published_at' => $item['published_at'],
                ]);
                $created++;
            } catch (QueryException) {
                // Duplicate source_url/slug from a concurrent run: already imported
                continue;
            }
        }

        return $created;
    }

    private function fetch(string $url): SimpleXMLElement
    {
        $response = Http::timeout(20)
            ->withHeaders(['User-Agent' => 'TechHubFeedReader/1.0', 'Accept' => 'application/rss+xml, application/atom+xml, application/xml, text/xml'])
            ->get($url)
            ->throw();

        $previous = libxml_use_internal_errors(true);
        $xml = simplexml_load_string($response->body(), SimpleXMLElement::class, LIBXML_NOCDATA | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $xml) {
            throw new RuntimeException(getLogicLang('rss_invalid_feed'));
        }

        return $xml;
    }

    /** @return array<int, array{title: string, link: string, excerpt: string, image: ?string, published_at: Carbon}> */
    private function items(SimpleXMLElement $xml): array
    {
        $items = [];

        // RSS 2.0
        foreach ($xml->channel->item ?? [] as $item) {
            $items[] = [
                'title' => $this->clean((string) $item->title),
                'link' => trim((string) $item->link),
                'excerpt' => $this->excerpt((string) $item->description),
                'image' => $this->image($item),
                'published_at' => $this->date((string) $item->pubDate),
            ];
        }

        // Atom
        foreach ($xml->entry ?? [] as $entry) {
            $link = '';
            foreach ($entry->link as $l) {
                $rel = (string) $l['rel'];
                if ($rel === '' || $rel === 'alternate') {
                    $link = (string) $l['href'];
                    break;
                }
            }
            $items[] = [
                'title' => $this->clean((string) $entry->title),
                'link' => trim($link),
                'excerpt' => $this->excerpt((string) ($entry->summary ?: $entry->content)),
                'image' => $this->image($entry),
                'published_at' => $this->date((string) ($entry->published ?: $entry->updated)),
            ];
        }

        return $items;
    }

    private function image(SimpleXMLElement $item): ?string
    {
        foreach ($item->enclosure ?? [] as $enclosure) {
            if (str_starts_with((string) $enclosure['type'], 'image/')) {
                return (string) $enclosure['url'];
            }
        }

        $media = $item->children(self::MEDIA_NS);
        foreach ([$media->content ?? null, $media->thumbnail ?? null] as $node) {
            if ($node && (string) $node->attributes()['url'] !== '') {
                return (string) $node->attributes()['url'];
            }
        }

        return null;
    }

    private function clean(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
    }

    private function excerpt(string $html): string
    {
        return Str::limit($this->clean($html), self::EXCERPT_LENGTH);
    }

    private function date(string $value): Carbon
    {
        try {
            return $value !== '' ? Carbon::parse($value) : now();
        } catch (Throwable) {
            return now();
        }
    }

    private function uniqueSlug(string $title, string $link): string
    {
        $base = Str::slug(Str::limit($title, 80, '')) ?: 'rss';
        $slug = $base.'-'.substr(md5($link), 0, 6);

        return $this->articleRepository->slugExists($slug) ? $slug.'-'.Str::lower(Str::random(4)) : $slug;
    }
}
