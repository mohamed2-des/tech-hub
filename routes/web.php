<?php

use App\Domain\Core\User\Http\Controllers\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
