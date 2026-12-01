<?php

use App\Domain\Core\ContactUs\Http\Controllers\V1\ContactUsController;
use App\Domain\Core\Faq\Http\Controllers\V1\FaqController;
use App\Domain\Core\Shared\Http\Controllers\V1\SharedController;
use App\Domain\Web\Account\Http\Controllers\V1\AccountController;
use App\Domain\Web\Articles\Http\Controllers\V1\ArticleController;
use App\Domain\Web\Auth\Http\Controllers\V1\AuthController;
use App\Domain\Web\Auth\Http\Controllers\V1\GoogleAuthController;
use App\Domain\Web\Comments\Http\Controllers\V1\CommentController;
use App\Domain\Web\Engagement\Http\Controllers\V1\EngagementController;
use App\Domain\Web\Newsletter\Http\Controllers\V1\NewsletterController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Web Frontend Routes (app/Domain/Web)
    |--------------------------------------------------------------------------
    */
    Route::prefix('web')->group(function () {
        Route::prefix('articles')->group(function () {
            Route::get('/', [ArticleController::class, 'index']);
            Route::get('/featured', [ArticleController::class, 'featured']);
            // Must stay above /{slug}, which would otherwise read "for-you" as an article slug
            Route::get('/for-you', [ArticleController::class, 'forYou'])->middleware('auth:sanctum');
            Route::get('/{slug}', [ArticleController::class, 'show']);
        });
        Route::get('/article-categories', [ArticleController::class, 'categories']);

        // Likes and bookmarks need a confirmed email and an active account
        Route::prefix('articles/{slug}')->middleware(['auth:sanctum', 'active', 'verified', 'throttle:60,1'])->group(function () {
            Route::post('/like', [EngagementController::class, 'like']);
            Route::delete('/like', [EngagementController::class, 'unlike']);
            Route::post('/bookmark', [EngagementController::class, 'bookmark']);
            Route::delete('/bookmark', [EngagementController::class, 'unbookmark']);
        });
        // Comments: reading is public; writing and reporting need a confirmed email and an active account
        Route::get('/articles/{slug}/comments', [CommentController::class, 'index']);
        Route::middleware(['auth:sanctum', 'active', 'verified'])->group(function () {
            Route::post('/articles/{slug}/comments', [CommentController::class, 'store'])->middleware('throttle:10,1');
            Route::patch('/comments/{id}', [CommentController::class, 'update'])->whereNumber('id')->middleware('throttle:20,1');
            Route::delete('/comments/{id}', [CommentController::class, 'destroy'])->whereNumber('id')->middleware('throttle:20,1');
            Route::post('/comments/{id}/report', [CommentController::class, 'report'])->whereNumber('id')->middleware('throttle:10,1');
        });

        // Reading your own saved list does not need a confirmed email
        Route::get('/library', [EngagementController::class, 'library'])->middleware(['auth:sanctum', 'active']);
        Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->middleware('throttle:6,1');

        // Reader accounts
        Route::prefix('auth')->group(function () {
            Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
            Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:web-login');
            Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:3,1');
            Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:6,1');
            Route::post('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
                ->whereNumber('id')
                ->middleware(['signed:relative', 'throttle:6,1'])
                ->name('web.auth.verify');

            Route::get('/google/redirect', [GoogleAuthController::class, 'redirect']);
            Route::get('/google/callback', [GoogleAuthController::class, 'callback']);
            Route::post('/google/exchange', [GoogleAuthController::class, 'exchange'])->middleware('throttle:10,1');

            Route::middleware('auth:sanctum')->group(function () {
                Route::get('/me', [AuthController::class, 'me']);
                Route::post('/logout', [AuthController::class, 'logout']);
                Route::post('/email/resend', [AuthController::class, 'resendVerification'])->middleware('throttle:2,1');
            });
        });

        Route::prefix('account')->middleware('auth:sanctum')->group(function () {
            Route::post('/profile', [AccountController::class, 'updateProfile']);
            Route::put('/interests', [AccountController::class, 'updateInterests']);
            Route::delete('/', [AccountController::class, 'destroy']);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Static Content
    |--------------------------------------------------------------------------
    */
    Route::prefix('static')->group(function () {
        Route::get('/privacy', [SharedController::class, 'privacyPolicy']);
        Route::get('/terms', [SharedController::class, 'termsAndConditions']);
        Route::get('/about-us', [SharedController::class, 'aboutUs']);
        Route::get('/social-links', [SharedController::class, 'media']);
        Route::get('/faqs', [FaqController::class, 'index']);
        Route::post('/contact-us', [ContactUsController::class, 'store']);
    });
});
