@extends('game.layout')

@section('content')
    <h1>{{ $won ? 'Gratulacje! Wygrywasz!' : 'Niestety, błędna odpowiedź!' }}</h1>
    <p>Kategoria: <strong>{{ $category->name }}</strong></p>
    <p>Twoja końcowa wygrana: <strong>{{ $prize }}</strong></p>

    <a href="{{ route('categories.index') }}" class="btn">Zagraj ponownie</a>
@endsection