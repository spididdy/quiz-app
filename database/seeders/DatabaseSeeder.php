<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Question;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Wypełnienie bazy startowymi kategoriami i pytaniami
    public function run(): void
    {
        $it = Category::create([
            'name' => 'Informatyka',
            'description' => 'Pytania o sieci, systemy operacyjne i programowanie.',
        ]);

        $general = Category::create([
            'name' => 'Wiedza ogólna',
            'description' => 'Klasyczne pytania z historii, geografii i nauki.',
        ]);

        $geo = Category::create([
            'name' => 'Geografia',
            'description' => 'Stolice, rzeki, góry i ciekawostki ze świata.',
        ]);

        $kino = Category::create([
            'name' => 'Kino i Seriale',
            'description' => 'Klasyki filmowe, reżyserzy i kultowe produkcje.',
        ]);

        $questions = [
            [$it->id, 1, 'Który protokół odpowiada za bezpieczne szyfrowanie ruchu WWW?', 'FTP', 'HTTP', 'HTTPS', 'SMTP', 'C'],
            [$it->id, 2, 'Co oznacza skrót SQL?', 'Structured Query Language', 'Simple Quick Logic', 'System Quality Layer', 'Server Query Link', 'A'],
            [$it->id, 3, 'Która komenda Git wysyła lokalne commity na zdalne repozytorium?', 'git pull', 'git push', 'git clone', 'git merge', 'B'],
            [$it->id, 4, 'Ile bitów liczy adres IPv4?', '16 bitów', '32 bity', '64 bity', '128 bitów', 'B'],
            [$it->id, 5, 'Który wzorzec architektoniczny wykorzystuje framework Laravel?', 'MVVM', 'MVP', 'MVC', 'Singleton', 'C'],

            [$general->id, 1, 'Ile wynosi pierwiastek kwadratowy z liczby 144?', '10', '12', '14', '16', 'B'],
            [$general->id, 2, 'Która planeta Układu Słonecznego jest najbliżej Słońca?', 'Wenus', 'Mars', 'Merkury', 'Ziemia', 'C'],
            [$general->id, 3, 'W którym roku uchwalono Konstytucję 3 maja?', '1791', '1772', '1795', '1815', 'A'],
            [$general->id, 4, 'Jaki symbol chemiczny ma złoto?', 'Ag', 'Fe', 'Au', 'Pb', 'C'],
            [$general->id, 5, 'Który ocean jest największy na Ziemi?', 'Atlantycki', 'Indyjski', 'Arktyczny', 'Spokojny', 'D'],

            [$geo->id, 1, 'Jaka jest stolica Norwegii?', 'Sztokholm', 'Oslo', 'Helsinki', 'Kopenhaga', 'B'],
            [$geo->id, 2, 'Przez ile państw przepływa Dunaj?', '6', '8', '10', '12', 'C'],
            [$geo->id, 3, 'Które jezioro jest najgłębsze na świecie?', 'Bajkał', 'Tanganika', 'Morze Kaspijskie', 'Jezioro Górne', 'A'],
            [$geo->id, 4, 'Na jakim kontynencie leży pustynia Atakama?', 'Afryka', 'Azja', 'Australia', 'Ameryka Południowa', 'D'],
            [$geo->id, 5, 'Które państwo ma najwięcej stref czasowych (wliczając terytoria zamorskie)?', 'Rosja', 'USA', 'Francja', 'Wielka Brytania', 'C'],

            [$kino->id, 1, 'Kto wyreżyserował film „Incepcja”?', 'Steven Spielberg', 'Christopher Nolan', 'Quentin Tarantino', 'Martin Scorsese', 'B'],
            [$kino->id, 2, 'Jak nazywa się fikcyjne miasto, w którym działa Batman?', 'Metropolis', 'Star City', 'Gotham City', 'Central City', 'C'],
            [$kino->id, 3, 'Który aktor wcielił się w postać Waltera White’a w „Breaking Bad”?', 'Bryan Cranston', 'Aaron Paul', 'Bob Odenkirk', 'Giancarlo Esposito', 'A'],
            [$kino->id, 4, 'W którym roku odbyła się premiera pierwszego filmu z serii „Matrix”?', '1997', '1999', '2001', '2003', 'B'],
            [$kino->id, 5, 'Który film jako pierwszy w historii zdobył Oscara za najlepszy film nieanglojęzyczny i najlepszy film jednocześnie?', 'Roma', 'Życie jest piękne', 'Parasite', 'Amour', 'C'],
        ];

        foreach ($questions as $q) {
            Question::create([
                'category_id' => $q[0],
                'level' => $q[1],
                'content' => $q[2],
                'option_a' => $q[3],
                'option_b' => $q[4],
                'option_c' => $q[5],
                'option_d' => $q[6],
                'correct_answer' => $q[7],
            ]);
        }
    }
}