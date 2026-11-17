@extends('game.layout')

@section('content')
    <h1>Wybierz kategorię quizu</h1>

    @foreach ($categories as $id => $category)
        <a href="{{ route('game.play', ['id' => $id]) }}" class="answer-box">
            <strong>{{ $category['name'] }}</strong> — {{ $category['description'] }}
        </a>
    @endforeach
@endsection