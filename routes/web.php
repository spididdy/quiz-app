<?php

use App\Http\Controllers\GameController;
use App\Http\Middleware\CheckCategoryAccess;
use Illuminate\Support\Facades\Route;

// Trasy aplikacji quizowej z obsługą formularzy POST
Route::get('/', [GameController::class, 'home'])->name('home');
Route::get('/kategorie', [GameController::class, 'categories'])->name('categories.index');

Route::get('/pytania/dodaj', [GameController::class, 'createQuestion'])->name('questions.create');
Route::post('/pytania/dodaj', [GameController::class, 'storeQuestion'])->name('questions.store');

Route::get('/pytania', [GameController::class, 'manageQuestions'])->name('questions.index');
Route::get('/pytania/{id}/edytuj', [GameController::class, 'editQuestion'])->name('questions.edit');
Route::put('/pytania/{id}', [GameController::class, 'updateQuestion'])->name('questions.update');
Route::delete('/pytania/{id}', [GameController::class, 'destroyQuestion'])->name('questions.destroy');

Route::middleware([CheckCategoryAccess::class])->group(function () {
    Route::get('/gra/{id}/wynik', [GameController::class, 'result'])->name('game.result');
    Route::get('/gra/{id}/{level?}', [GameController::class, 'play'])->name('game.play');
    Route::post('/gra/{id}/{level}/odpowiedz', [GameController::class, 'checkAnswer'])->name('game.answer');
});