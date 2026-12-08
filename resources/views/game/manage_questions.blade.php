@extends('game.layout')

@section('content')
    <h2>Zarządzanie bazą pytań ({{ $questions->count() }})</h2>
    <p>Najnowsze pytania (w tym dodane przez Ciebie) znajdują się na samej górze listy:</p>

    @if (session('success'))
        <div style="background: #1e4620; color: #a3e635; padding: 12px; border-radius: 6px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    @foreach ($questions as $q)
        <div class="category-card" style="margin-bottom: 12px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 15px; flex-wrap: wrap;">
                <div style="flex: 1;">
                    <small style="color: #f39c12;">
                        {{ $q->category->name ?? 'Brak kategorii' }} | Poziom {{ $q->level }} | Poprawna: <strong>{{ $q->correct_answer }}</strong>
                    </small>
                    <h4 style="margin: 6px 0;">{{ $q->content }}</h4>
                    <small style="color: #cbd5e1;">
                        A: {{ $q->option_a }} | B: {{ $q->option_b }} | C: {{ $q->option_c }} | D: {{ $q->option_d }}
                    </small>
                </div>

                <div style="display: flex; gap: 8px; align-items: center;">
                    <a href="{{ route('questions.edit', $q->id) }}" class="btn">Edytuj</a>

                    <form method="POST" action="{{ route('questions.destroy', $q->id) }}" onsubmit="return confirm('Na pewno usunąć to pytanie?');" style="margin: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn" style="background: #991b1b; color: #ffffff;">Usuń</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection