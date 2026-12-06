<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| The landing page is a single server-rendered route. Search, category
| filtering and form validation happen client-side with jQuery.
|
*/

Route::get('/', HomeController::class)->name('home');
