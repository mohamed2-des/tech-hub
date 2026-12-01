<?php

use App\Domain\Web\Share\Http\Controllers\V1\ShareController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Shared article links: Open Graph tags for previews, then a redirect to the web frontend
Route::get('/s/{slug}', [ShareController::class, 'show'])->name('share.article');
