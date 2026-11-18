@extends('game.layout')

@section('content')
    <h1>Dodaj nowe pytanie do quizu</h1>

    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('questions.store') }}">
        @csrf

        <div class="form-group">
            <label>Kategoria:</label>
            <select name="category_id">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Poziom pytania (1 = 1 000 zł ... 5 = 1 000 000 zł):</label>
            <select name="level">
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" {{ old('level') == $i ? 'selected' : '' }}>Poziom {{ $i }}</option>
                @endfor
            </select>
        </div>

        <div class="form-group">
            <label>Treść pytania:</label>
            <input type="text" name="content" value="{{ old('content') }}" placeholder="Wpisz treść pytania (min. 5 znaków)">
        </div>

        <div class="form-group"><label>Odpowiedź A:</label><input type="text" name="option_a" value="{{ old('option_a') }}"></div>
        <div class="form-group"><label>Odpowiedź B:</label><input type="text" name="option_b" value="{{ old('option_b') }}"></div>
        <div class="form-group"><label>Odpowiedź C:</label><input type="text" name="option_c" value="{{ old('option_c') }}"></div>
        <div class="form-group"><label>Odpowiedź D:</label><input type="text" name="option_d" value="{{ old('option_d') }}"></div>

        <div class="form-group">
            <label>Poprawna odpowiedź:</label>
            <select name="correct_answer">
                @foreach (['A', 'B', 'C', 'D'] as $letter)
                    <option value="{{ $letter }}" {{ old('correct_answer') === $letter ? 'selected' : '' }}>{{ $letter }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn">Zapisz pytanie</button>
    </form>
@endsection