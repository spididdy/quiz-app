<?php

namespace App\Http\Controllers;

class GameController extends Controller
{
    // Dane startowe do widoków przed podpięciem bazy danych
    private array $categories = [
        '1' => [
            'name' => 'Informatyka',
            'description' => 'Pytania o sieci, systemy operacyjne i programowanie.',
            'question' => [
                'text' => 'Który protokół odpowiada za bezpieczne szyfrowanie ruchu WWW?',
                'answers' => ['A' => 'FTP', 'B' => 'HTTP', 'C' => 'HTTPS', 'D' => 'SMTP'],
            ],
        ],
        '2' => [
            'name' => 'Wiedza ogólna',
            'description' => 'Klasyczne pytania z historii, geografii i nauki.',
            'question' => [
                'text' => 'Ile wynosi pierwiastek kwadratowy z liczby 144?',
                'answers' => ['A' => '10', 'B' => '12', 'C' => '14', 'D' => '16'],
            ],
        ],
    ];

    public function home()
    {
        return view('game.home');
    }

    public function categories()
    {
        return view('game.categories', [
            'categories' => $this->categories,
        ]);
    }

    public function play(string $id)
    {
        $prizes = [1 => '1 000 zł', 2 => '5 000 zł', 3 => '40 000 zł', 4 => '250 000 zł', 5 => '1 000 000 zł'];
        $selected = $this->categories[$id];

        return view('game.play', [
            'categoryId' => $id,
            'categoryName' => $selected['name'],
            'question' => $selected['question'],
            'questionNumber' => 1,
            'currentPrize' => $prizes[1],
            'prizes' => $prizes,
        ]);
    }

    public function result(string $id)
    {
        $categoryName = $this->categories[$id]['name'];
        return "<h1>Koniec gry ({$categoryName})</h1><p>Twoja wygrana: 1 000 zł</p><p><a href='/kategorie'>Wróć do kategorii</a></p>";
    }
}