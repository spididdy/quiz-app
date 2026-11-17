@extends('game.layout')

@section('content')
    <h1>Wybierz kategorię quizu</h1>

    @foreach ($categories as $category)
        <a href="{{ route('game.play', ['id' => $category->id]) }}" class="answer-box">
            <strong>{{ $category->name }}</strong> — {{ $category->description }}
        </a>
    @endforeach
@endsection