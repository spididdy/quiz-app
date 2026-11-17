<?php

use App\Http\Controllers\GameController;
use App\Http\Middleware\CheckCategoryAccess;
use Illuminate\Support\Facades\Route;

// Trasy aplikacji podpięte pod GameController oraz middleware
Route::get('/', [GameController::class, 'home'])->name('home');
Route::get('/kategorie', [GameController::class, 'categories'])->name('categories.index');

Route::middleware([CheckCategoryAccess::class])->group(function () {
    Route::get('/gra/{id}', [GameController::class, 'play'])->name('game.play');
    Route::get('/gra/{id}/wynik', [GameController::class, 'result'])->name('game.result');
});