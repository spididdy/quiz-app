@extends('game.layout')

@section('content')
    <h1>Milionerzy — Edycja Quizowa</h1>
    <p>Sprawdź swoją wiedzę i zawalcz o wirtualny milion.</p>
    <a href="{{ route('categories.index') }}" class="btn">Rozpocznij grę</a>
@endsection