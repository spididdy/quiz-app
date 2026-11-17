<?php

namespace App\Http\Controllers;

use App\Models\Category;

class GameController extends Controller
{
    // Pobieranie kategorii i pytań z bazy za pomocą modeli Eloquent
    public function home()
    {
        return view('game.home');
    }

    public function categories()
    {
        return view('game.categories', [
            'categories' => Category::all(),
        ]);
    }

    public function play(string $id)
    {
        $prizes = [1 => '1 000 zł', 2 => '5 000 zł', 3 => '40 000 zł', 4 => '250 000 zł', 5 => '1 000 000 zł'];
        $category = Category::with('questions')->findOrFail($id);
        $question = $category->questions->where('level', 1)->first();

        return view('game.play', [
            'category' => $category,
            'question' => $question,
            'questionNumber' => 1,
            'currentPrize' => $prizes[1],
            'prizes' => $prizes,
        ]);
    }

    public function result(string $id)
    {
        $category = Category::findOrFail($id);
        return "<h1>Koniec gry ({$category->name})</h1><p>Twoja wygrana: 1 000 zł</p><p><a href='/kategorie'>Wróć do kategorii</a></p>";
    }
}