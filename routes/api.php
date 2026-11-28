<?php

use Illuminate\Support\Facades\Route;
use App\Domain\Core\Faq\Http\Controllers\V1\FaqController;
use App\Domain\Core\Auth\Http\Controllers\V1\AuthController;
use App\Domain\Core\Chat\Http\Controllers\V1\MessageController;
use App\Domain\Core\Coupon\Http\Controllers\V1\CouponController;
use App\Domain\Core\Rating\Http\Controllers\V1\RatingController;
use App\Domain\Core\Shared\Http\Controllers\V1\SharedController;
use App\Domain\Core\Wallet\Http\Controllers\V1\WalletController;
use App\Domain\Core\ContactUs\Http\Controllers\V1\ContactUsController;
use App\Domain\Core\LoyaltyPoint\Http\Controllers\V1\LoyaltyPointController;



Route::prefix('v1')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Auth Public Routes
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


    Route::prefix('static')->group(function () {
        Route::get('/privacy', [SharedController::class, 'privacyPolicy']);
        Route::get('/terms', [SharedController::class, 'termsAndConditions']);
        Route::get('/about-us', [SharedController::class, 'aboutUs']);
        Route::get('/faqs', [FaqController::class, 'index']);
        Route::post('/contact-us', [ContactUsController::class, 'store']);
    });



    /*
        |--------------------------------------------------------------------------
        | Shared Public Routes
        |--------------------------------------------------------------------------
        */
    Route::prefix('shared')->group(function () {
        Route::get('/categories', [SharedController::class, 'category']);
        Route::get('/{id}/sub-categories', [SharedController::class, 'subCategory']);
        Route::get('/cities', [SharedController::class, 'cities']);
        Route::get('/cancel-reasons', [SharedController::class, 'cancelReasons']);
        Route::get('/payment-methods', [SharedController::class, 'paymentMethods']);
    });
    /*
    |--------------------------------------------------------------------------
    | Protected Routes (Require Auth)
    |--------------------------------------------------------------------------
    */
    Route::middleware('auth:sanctum')->group(function () {

        /*
        |-------------------------
        | settings Protected Routes
        |-------------------------
        */
        Route::prefix('settings')->group(function () {
            Route::post('/change-notification-status', [SharedController::class, 'changeNotificationStatus']);
            Route::post('/update-language', [SharedController::class, 'changeLanguage']);
        });

        /*
        /----------------------------------
        | Notifications Routes
        |----------------------------------
        */
        Route::prefix('notifications')->group(function () {
            Route::get('/', [SharedController::class, 'notifications']);
            Route::post('/mark-as-read', [SharedController::class, 'markASRead']);
        });


        /*
        |-------------------------
        | Wallet Routes
        |-------------------------
        */
        Route::prefix('wallet')->group(function () {
            Route::get('/history', [WalletController::class, 'history']);
            Route::post('/deposit', [WalletController::class, 'deposit']);
        });

        /*
        |-------------------------
        | Loyalty Points Routes
        |-------------------------
        */
        Route::prefix('loyalty-points')->group(function () {
            Route::get('/', [LoyaltyPointController::class, 'index']);
        });

        /*
        |-------------------------
        | User Routes

        |-------------------------
        */
        Route::prefix('user')->group(function () {


            // Rate
            Route::post('/rate-user', [RatingController::class, 'rateUser']);
            Route::get('/ratings', [RatingController::class, 'userRatings']);
           
            // ------------------------------------------------------------
            // coupon routes
            // ------------------------------------------------------------
            Route::prefix('coupons')->group(function () {
                Route::post('/apply', [CouponController::class, 'applyCoupon']);
                Route::post('/remove', [CouponController::class, 'removeCoupon']);
            });

        });




        /*
        |--------------------------------------------------------------------------
        | Chat/Messages Routes
        |--------------------------------------------------------------------------
        */
        Route::prefix('messages')->group(function () {
            Route::get('/chat/{chat_id}', [MessageController::class, 'getMessagesByChat']);
            Route::post('/send', [MessageController::class, 'sendMessage']);
        });
    });
});
