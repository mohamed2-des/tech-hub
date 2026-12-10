<?php

namespace App\Console\Commands;

use App\Domain\Web\Articles\Services\V1\RssImportService;
use Illuminate\Console\Command;

class FetchArticleCoversCommand extends Command
{
    protected $signature = 'articles:fetch-covers {--limit=100 : How many imported articles without a cover to check}';

    protected $description = 'Give imported articles without a cover the image of their source page (og:image)';

    public function handle(RssImportService $importService): int
    {
        $result = $importService->backfillCovers(max(1, (int) $this->option('limit')));

        $this->info("Checked {$result['checked']} article(s), found {$result['found']} cover(s).");

        return self::SUCCESS;
    }
}
