<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Question;
use Illuminate\Http\Request;

class GameController extends Controller
{
    private array $prizes = [1 => '1 000 zł', 2 => '5 000 zł', 3 => '40 000 zł', 4 => '250 000 zł', 5 => '1 000 000 zł'];

    // Obsługa rozgrywki, sprawdzania odpowiedzi oraz formularza dodawania pytań
    public function home()
    {
        return view('game.home');
    }

    public function categories()
    {
        return view('game.categories', ['categories' => Category::all()]);
    }

    public function play(string $id, int $level = 1)
    {
        $category = Category::with('questions')->findOrFail($id);
        $question = $category->questions()->where('level', $level)->inRandomOrder()->first();

        if (!$question) {
            return redirect()->route('game.result', ['id' => $id])->with(['won' => true, 'prize' => $this->prizes[$level - 1] ?? '0 zł']);
        }

        return view('game.play', [
            'category' => $category,
            'question' => $question,
            'questionNumber' => $level,
            'currentPrize' => $this->prizes[$level],
            'prizes' => $this->prizes,
        ]);
    }

    public function checkAnswer(Request $request, string $id, int $level)
    {
        $validated = $request->validate([
            'question_id' => 'required|exists:questions,id',
            'answer' => 'required|in:A,B,C,D',
        ]);

        $question = Question::findOrFail($validated['question_id']);

        if ($validated['answer'] !== $question->correct_answer) {
            return redirect()->route('game.result', ['id' => $id])->with(['won' => false, 'prize' => '0 zł']);
        }

        if ($level >= count($this->prizes)) {
            return redirect()->route('game.result', ['id' => $id])->with(['won' => true, 'prize' => $this->prizes[$level]]);
        }

        return redirect()->route('game.play', ['id' => $id, 'level' => $level + 1]);
    }

    public function result(string $id)
    {
        return view('game.result', [
            'category' => Category::findOrFail($id),
            'won' => session('won', false),
            'prize' => session('prize', '0 zł'),
        ]);
    }

    public function createQuestion()
    {
        return view('game.create_question', ['categories' => Category::all()]);
    }

    public function storeQuestion(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'level' => 'required|integer|min:1|max:5',
            'content' => 'required|string|max:255',
            'option_a' => 'required|string|max:255',
            'option_b' => 'required|string|max:255',
            'option_c' => 'required|string|max:255',
            'option_d' => 'required|string|max:255',
            'correct_answer' => 'required|in:A,B,C,D',
        ], [
            'content.required' => 'Treść pytania jest wymagana.',
            'option_a.required' => 'Odpowiedź A jest wymagana.',
            'option_b.required' => 'Odpowiedź B jest wymagana.',
            'option_c.required' => 'Odpowiedź C jest wymagana.',
            'option_d.required' => 'Odpowiedź D jest wymagana.',
        ]);

        Question::create($validated);

        return redirect()->route('categories.index')->with('success', 'Nowe pytanie zostało dodane do bazy!');
    }
    public function manageQuestions()
    {
        $categories = Category::with(['questions' => function ($query) {
            $query->orderBy('level')->orderByDesc('id');
        }])->get();

        $totalQuestions = $categories->sum(fn ($cat) => $cat->questions->count());

        return view('game.manage_questions', compact('categories', 'totalQuestions'));
    }

    public function editQuestion($id)
    {
        $question = Question::findOrFail($id);
        $categories = Category::all();
        return view('game.edit_question', compact('question', 'categories'));
    }

    public function updateQuestion(Request $request, $id)
    {
        $question = Question::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'level' => 'required|integer|min:1|max:5',
            'content' => 'required|string|max:255',
            'option_a' => 'required|string|max:255',
            'option_b' => 'required|string|max:255',
            'option_c' => 'required|string|max:255',
            'option_d' => 'required|string|max:255',
            'correct_answer' => 'required|in:A,B,C,D',
        ], [
            'content.required' => 'Treść pytania jest wymagana.',
            'option_a.required' => 'Odpowiedź A jest wymagana.',
            'option_b.required' => 'Odpowiedź B jest wymagana.',
            'option_c.required' => 'Odpowiedź C jest wymagana.',
            'option_d.required' => 'Odpowiedź D jest wymagana.',
        ]);

        $question->update($validated);

        return redirect()->route('questions.index')->with('success', 'Pytanie zostało zaktualizowane!');
    }

    public function destroyQuestion($id)
    {
        $question = Question::findOrFail($id);
        $question->delete();

        return redirect()->route('questions.index')->with('success', 'Pytanie zostało usunięte z bazy!');
    }
}