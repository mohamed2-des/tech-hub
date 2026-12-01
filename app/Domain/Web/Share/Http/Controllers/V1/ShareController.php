<?php

namespace App\Domain\Web\Share\Http\Controllers\V1;

use App\Domain\Web\Share\Services\V1\ShareService;
use App\Http\Controllers\Controller;

/**
 * The link readers share: /s/{slug}. Preview bots (WhatsApp, LinkedIn, X, Telegram) do not run
 * JavaScript, so this small page gives them the article's Open Graph tags; people are sent on
 * to the article in the web frontend straight away.
 */
class ShareController extends Controller
{
    public function __construct(private ShareService $shareService) {}

    public function show(string $slug)
    {
        $preview = $this->shareService->preview($slug);
        if ($preview === null) {
            return redirect()->away($this->shareService->frontendHomeUrl());
        }

        return response()
            ->view('share.article', ['preview' => $preview])
            ->header('Cache-Control', 'public, max-age=600');
    }
}
