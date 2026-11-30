<?php

use App\Domain\Core\Auth\Http\Controllers\V1\AuthController;
use App\Domain\Core\ContactUs\Http\Controllers\V1\ContactUsController;
use App\Domain\Core\Faq\Http\Controllers\V1\FaqController;
use App\Domain\Core\Shared\Http\Controllers\V1\SharedController;
use App\Domain\Web\Articles\Http\Controllers\V1\ArticleController;
use App\Domain\Web\Newsletter\Http\Controllers\V1\NewsletterController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Web Frontend Routes (app/Domain/Web) — public
    |--------------------------------------------------------------------------
    */
    Route::prefix('web')->group(function () {
        Route::prefix('articles')->group(function () {
            Route::get('/', [ArticleController::class, 'index']);
            Route::get('/featured', [ArticleController::class, 'featured']);
            Route::get('/{slug}', [ArticleController::class, 'show']);
        });
        Route::get('/article-categories', [ArticleController::class, 'categories']);
        Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->middleware('throttle:6,1');
    });

    /*
    |--------------------------------------------------------------------------
    | Auth Routes (legacy template — rebuilt in step 3)
    |--------------------------------------------------------------------------
    */
    Route::prefix('auth')->group(function () {
        Route::get('/profile', [AuthController::class, 'getProfile'])->middleware('auth:sanctum');
        Route::post('/update-profile', [AuthController::class, 'updateProfile'])->middleware('auth:sanctum');
        Route::post('/update-company-profile', [AuthController::class, 'updateCompanyProfile'])->middleware('auth:sanctum');
        Route::post('/check-phone', [AuthController::class, 'checkPhone']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
        Route::post('/delete-account', [AuthController::class, 'deleteAccount'])->middleware('auth:sanctum');
        Route::get('check-delete-account', [AuthController::class, 'checkDeleteAccount'])->middleware('auth:sanctum');
        Route::post('/update-location', [AuthController::class, 'updateLocation'])->middleware('auth:sanctum');
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/technical-register', [AuthController::class, 'technicalRegister']);
        Route::post('/company-register', [AuthController::class, 'companyRegister']);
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

    Route::prefix('shared')->group(function () {
        Route::get('/cities', [SharedController::class, 'cities']);
    });

    /*
    |--------------------------------------------------------------------------
    | Protected Routes (Require Auth)
    |--------------------------------------------------------------------------
    */
    Route::middleware('auth:sanctum')->group(function () {
        Route::prefix('settings')->group(function () {
            Route::post('/update-language', [SharedController::class, 'changeLanguage']);
        });
    });
});
