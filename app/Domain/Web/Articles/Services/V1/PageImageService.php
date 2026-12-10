<?php

namespace App\Domain\Web\Articles\Services\V1;

use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Finds the cover a publisher declares for an article page: its Open Graph / Twitter image,
 * the picture social networks show when the link is shared. Used when a feed item has none.
 */
class PageImageService
{
    private const TIMEOUT_SECONDS = 8;

    /** Only the page head is needed; stop reading after this many bytes */
    private const MAX_BYTES = 512_000;

    public function find(string $pageUrl): ?string
    {
        if (! $this->isHttpUrl($pageUrl)) {
            return null;
        }

        try {
            $response = Http::timeout(self::TIMEOUT_SECONDS)
                ->withHeaders(['User-Agent' => 'TechHubFeedReader/1.0', 'Accept' => 'text/html'])
                ->get($pageUrl);
        } catch (Throwable) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        return $this->fromHtml(substr($response->body(), 0, self::MAX_BYTES), $pageUrl);
    }

    /** The og:image / twitter:image of an HTML document, as an absolute http(s) URL. */
    public function fromHtml(string $html, string $pageUrl): ?string
    {
        foreach (['og:image:secure_url', 'og:image', 'og:image:url', 'twitter:image', 'twitter:image:src'] as $key) {
            if ($url = $this->metaContent($html, $key)) {
                $absolute = $this->absolute(html_entity_decode($url, ENT_QUOTES | ENT_HTML5), $pageUrl);
                if ($absolute) {
                    return $absolute;
                }
            }
        }

        return null;
    }

    private function metaContent(string $html, string $key): ?string
    {
        $name = preg_quote($key, '/');
        // property/name may come before or after content
        $patterns = [
            '/<meta[^>]+(?:property|name)\s*=\s*["\']'.$name.'["\'][^>]*content\s*=\s*["\']([^"\']+)["\']/i',
            '/<meta[^>]+content\s*=\s*["\']([^"\']+)["\'][^>]*(?:property|name)\s*=\s*["\']'.$name.'["\']/i',
        ];
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $html, $m)) {
                return trim($m[1]);
            }
        }

        return null;
    }

    /** Resolves protocol-relative and root-relative URLs against the page; anything else non-http is dropped. */
    public function absolute(string $url, string $pageUrl): ?string
    {
        $url = trim($url);
        if ($url === '' || str_starts_with($url, 'data:')) {
            return null;
        }
        if (str_starts_with($url, '//')) {
            $url = (parse_url($pageUrl, PHP_URL_SCHEME) ?: 'https').':'.$url;
        } elseif (str_starts_with($url, '/')) {
            $parts = parse_url($pageUrl);
            if (empty($parts['scheme']) || empty($parts['host'])) {
                return null;
            }
            $url = $parts['scheme'].'://'.$parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '').$url;
        }

        return $this->isHttpUrl($url) ? $url : null;
    }

    private function isHttpUrl(string $url): bool
    {
        return in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true) && filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
}
