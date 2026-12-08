@extends('game.layout')

@section('content')
    <h2>Wybierz kategorię pytań</h2>
    <p>Kliknij wybraną dziedzinę, aby rozpocząć grę o milion:</p>

    <div id="react-categories" data-categories='@json($categories)'></div>
@endsection