<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::get('/run-create-cashfree-plugin', function () {

    if (!app()->isLocal()) {
        // abort(403, 'Not allowed');
    }

    Artisan::call('cms:plugin:create', [
        'name' => 'cashfree'
    ]);

    return nl2br(Artisan::output());
});
