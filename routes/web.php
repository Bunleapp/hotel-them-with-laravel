<?php

use Illuminate\Support\Facades\Route;


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get(
    '/categories',
    [
        App\Http\Controllers\CategoryController::class,
        'index'
    ]
);

// Page Routes
Route::get('/', [App\Http\Controllers\PageController::class, 'index'])->name('pages.home');
Route::get('/services', [App\Http\Controllers\PageController::class, 'services'])->name('pages.services');

// Backend Routes
Route::group([
    'middleware' => 'auth'
], function () {
    Route::resource('/backend/services', App\Http\Controllers\Backend\ServiceController::class);
});
