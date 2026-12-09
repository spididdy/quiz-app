@extends('game.layout')

@section('content')
    <h2>Edytuj pytanie #{{ $question->id }}</h2>

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('questions.update', $question->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kategoria:</label>
            <select name="category_id">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $question->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Poziom pytania (1 = 1 000 zł ... 5 = 1 000 000 zł):</label>
            <select name="level">
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" {{ old('level', $question->level) == $i ? 'selected' : '' }}>Poziom {{ $i }}</option>
                @endfor
            </select>
        </div>

        <div class="form-group">
            <label>Treść pytania:</label>
            <input type="text" name="content" value="{{ old('content', $question->content) }}">
        </div>

        <div class="form-group"><label>Odpowiedź A:</label><input type="text" name="option_a" value="{{ old('option_a', $question->option_a) }}"></div>
        <div class="form-group"><label>Odpowiedź B:</label><input type="text" name="option_b" value="{{ old('option_b', $question->option_b) }}"></div>
        <div class="form-group"><label>Odpowiedź C:</label><input type="text" name="option_c" value="{{ old('option_c', $question->option_c) }}"></div>
        <div class="form-group"><label>Odpowiedź D:</label><input type="text" name="option_d" value="{{ old('option_d', $question->option_d) }}"></div>

        <div class="form-group">
            <label>Poprawna odpowiedź:</label>
            <select name="correct_answer">
                @foreach (['A', 'B', 'C', 'D'] as $letter)
                    <option value="{{ $letter }}" {{ old('correct_answer', $question->correct_answer) === $letter ? 'selected' : '' }}>{{ $letter }}</option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 8px;">
            <button type="submit" class="btn">Zapisz zmiany</button>
            <a href="{{ route('questions.index') }}" class="btn" style="background: #334155; color: #ffffff;">Anuluj</a>
        </div>
    </form>
@endsection