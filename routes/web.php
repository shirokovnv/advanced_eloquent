<?php

use App\Http\Controllers\DemoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/demo/1');

Route::group(['prefix' => 'demo'], function() {
    Route::get('/1', [DemoController::class, 'demoOne']);
    Route::get('/2', [DemoController::class, 'demoTwo']);
    Route::get('/3', [DemoController::class, 'demoThree']);
    Route::get('/4', [DemoController::class, 'demoFour']);
    Route::get('/5', [DemoController::class, 'demoFive']);
});
