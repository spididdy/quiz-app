@extends('game.layout')

@section('content')
    <h2>Edytuj pytanie #{{ $question->id }}</h2>

    @if ($errors->any())
        <div style="background: #7f1d1d; color: #fecaca; padding: 12px; border-radius: 6px; margin-bottom: 15px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $fieldStyle = 'width: 100%; padding: 10px; margin-top: 6px; margin-bottom: 16px; border-radius: 6px; border: 1px solid #3a506b; background: #0b132b; color: #ffffff; box-sizing: border-box;';
    @endphp

    <form method="POST" action="{{ route('questions.update', $question->id) }}">
        @csrf
        @method('PUT')

        <div>
            <label><strong>Kategoria:</strong></label>
            <select name="category_id" style="{{ $fieldStyle }}">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" style="background: #0b132b; color: #ffffff;" {{ $question->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label><strong>Poziom pytania (1 = 1 000 zł ... 5 = 1 000 000 zł):</strong></label>
            <select name="level" style="{{ $fieldStyle }}">
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" style="background: #0b132b; color: #ffffff;" {{ old('level', $question->level) == $i ? 'selected' : '' }}>
                        Poziom {{ $i }}
                    </option>
                @endfor
            </select>
        </div>

        <div>
            <label><strong>Treść pytania:</strong></label>
            <input type="text" name="content" value="{{ old('content', $question->content) }}" style="{{ $fieldStyle }}">
        </div>

        <div>
            <label><strong>Odpowiedź A:</strong></label>
            <input type="text" name="option_a" value="{{ old('option_a', $question->option_a) }}" style="{{ $fieldStyle }}">
        </div>

        <div>
            <label><strong>Odpowiedź B:</strong></label>
            <input type="text" name="option_b" value="{{ old('option_b', $question->option_b) }}" style="{{ $fieldStyle }}">
        </div>

        <div>
            <label><strong>Odpowiedź C:</strong></label>
            <input type="text" name="option_c" value="{{ old('option_c', $question->option_c) }}" style="{{ $fieldStyle }}">
        </div>

        <div>
            <label><strong>Odpowiedź D:</strong></label>
            <input type="text" name="option_d" value="{{ old('option_d', $question->option_d) }}" style="{{ $fieldStyle }}">
        </div>

        <div>
            <label><strong>Poprawna odpowiedź:</strong></label>
            <select name="correct_answer" style="{{ $fieldStyle }}">
                @foreach (['A', 'B', 'C', 'D'] as $letter)
                    <option value="{{ $letter }}" style="background: #0b132b; color: #ffffff;" {{ $question->correct_answer === $letter ? 'selected' : '' }}>
                        {{ $letter }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 8px;">
            <button type="submit" class="btn">Zapisz zmiany</button>
            <a href="{{ route('questions.index') }}" class="btn" style="background: #334155; color: #ffffff;">Anuluj</a>
        </div>
    </form>
@endsection