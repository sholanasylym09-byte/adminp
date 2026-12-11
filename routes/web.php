<?php

use App\Http\Controllers\Adverts;
use App\Http\Controllers\Categories;
use App\Http\Controllers\People;
use App\Http\Controllers\SessionController;
use App\Http\Moderator;
use App\Panel;
use Illuminate\Support\Facades\Route;

Route::view('/login', 'login')->name('login');
Route::post('/login', [SessionController::class, 'store']);
Route::middleware(['auth', Moderator::class])->group(function () {
    Route::post('/logout', [SessionController::class, 'destroy']);
    Route::get('/', [Panel::class, 'home']);
    Route::get('/categories', [Categories::class, 'index']);
    Route::post('/categories/{category?}', [Categories::class, 'save']);
    Route::delete('/categories/{category}', [Categories::class, 'remove']);
    Route::get('/users', [People::class, 'index']);
    Route::get('/users/{user}', [People::class, 'show']);
    Route::get('/adverts', [Adverts::class, 'index']);
    Route::get('/adverts/export', [Adverts::class, 'export']);
    Route::get('/adverts/{id}', [Adverts::class, 'show'])->whereNumber('id');
    Route::post('/adverts/{id}/status', [Adverts::class, 'change'])->whereNumber('id');
    Route::post('/adverts/{id}/service/{cancel?}', [Adverts::class, 'service'])->whereNumber('id');
});
