<?php

namespace App\Jobs;

use App\Domain\Web\Articles\Services\V1\RssImportService;
use App\Models\RssFeed\RssFeed;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class ImportRssFeedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public function __construct(private int $feedId) {}

    public function handle(RssImportService $importService): void
    {
        $feed = RssFeed::find($this->feedId);
        if (! $feed || ! $feed->is_active) {
            return;
        }

        try {
            $created = $importService->import($feed);
            Log::info('RSS import finished', ['feed_id' => $feed->id, 'created' => $created]);
        } catch (Throwable $e) {
            Log::warning('RSS import failed', ['feed_id' => $feed->id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }
}
