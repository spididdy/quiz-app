<?php

namespace App\Http\Controllers;

class GameController extends Controller
{
    // Obsługa głównych ekranów gry Milionerzy
    public function home()
    {
        return '<h1>Milionerzy - Strona główna</h1><p><a href="/kategorie">Wybierz kategorię quizu</a></p>';
    }

    public function categories()
    {
        return '<h1>Wybierz kategorię</h1>
                <ul>
                    <li><a href="/gra/1">Kategoria 1: Informatyka</a></li>
                    <li><a href="/gra/2">Kategoria 2: Wiedza ogólna</a></li>
                </ul>';
    }

    public function play(string $id)
    {
        return "<h1>Rozgrywka - Kategoria nr {$id}</h1>
                <p>Pytanie za 1 000 zł...</p>
                <p><a href='/gra/{$id}/wynik'>Zakończ grę i zobacz wynik</a></p>";
    }

    public function result(string $id)
    {
        return "<h1>Koniec gry (Kategoria nr {$id})</h1>
                <p>Twoja wygrana: 1 000 zł</p>
                <p><a href='/kategorie'>Zagraj ponownie</a></p>";
    }
}