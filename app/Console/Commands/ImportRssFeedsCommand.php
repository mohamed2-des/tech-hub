<?php

namespace App\Console\Commands;

use App\Jobs\ImportRssFeedJob;
use App\Models\RssFeed\RssFeedRepository;
use Illuminate\Console\Command;

class ImportRssFeedsCommand extends Command
{
    protected $signature = 'articles:import-rss {--sync : Run the imports now instead of queueing them}';

    protected $description = 'Import new articles from every active RSS feed';

    public function handle(RssFeedRepository $feedRepository): int
    {
        $feeds = $feedRepository->activeFeeds();

        foreach ($feeds as $feed) {
            $this->option('sync')
                ? ImportRssFeedJob::dispatchSync($feed->id)
                : ImportRssFeedJob::dispatch($feed->id);
            $this->line(($this->option('sync') ? 'Imported' : 'Queued')." feed #{$feed->id} {$feed->name}");
        }

        $this->info("Done: {$feeds->count()} feed(s).");

        return self::SUCCESS;
    }
}
