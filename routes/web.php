<?php

use Illuminate\Support\Facades\Route;

// Definicja podstawowych tras dla gry quizowej Milionerzy
Route::get('/', function () {
    return '<h1>Milionerzy - Strona główna</h1><p><a href="/kategorie">Wybierz kategorię quizu</a></p>';
})->name('home');

Route::get('/kategorie', function () {
    return '<h1>Wybierz kategorię</h1>
            <ul>
                <li><a href="/gra/1">Kategoria 1: Informatyka</a></li>
                <li><a href="/gra/2">Kategoria 2: Wiedza ogólna</a></li>
            </ul>';
})->name('categories.index');

Route::get('/gra/{id}', function (string $id) {
    return "<h1>Rozgrywka - Kategoria nr {$id}</h1>
            <p>Pytanie za 1 000 zł...</p>
            <p><a href='/gra/{$id}/wynik'>Zakończ grę i zobacz wynik</a></p>";
})->name('game.play');

Route::get('/gra/{id}/wynik', function (string $id) {
    return "<h1>Koniec gry (Kategoria nr {$id})</h1>
            <p>Twoja wygrana: 1 000 zł</p>
            <p><a href='/kategorie'>Zagraj ponownie</a></p>";
})->name('game.result');