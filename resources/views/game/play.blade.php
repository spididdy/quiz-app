@extends('game.layout')

@section('content')
    <h2>Kategoria: {{ $category->name }}</h2>
    <p>Pytanie nr {{ $questionNumber }} z {{ count($prizes) }} — gramy o: <strong>{{ $currentPrize }}</strong></p>

    @php
        $boardProps = [
            'categoryId' => $category->id,
            'level' => $questionNumber,
            'questionId' => $question->id,
            'questionContent' => $question->content,
            'answers' => [
                'A' => $question->option_a,
                'B' => $question->option_b,
                'C' => $question->option_c,
                'D' => $question->option_d,
            ],
            'correctAnswer' => $question->correct_answer,
            'actionUrl' => route('game.answer', ['id' => $category->id, 'level' => $questionNumber]),
            'csrfToken' => csrf_token(),
        ];
    @endphp

    <div id="react-question-board" data-props='@json($boardProps)'></div>

    <hr style="border-color: #3a506b; margin: 25px 0;">
    <h4>Drabinka nagród:</h4>
    <ul>
        @foreach ($prizes as $step => $prize)
            <li class="{{ $step === $questionNumber ? 'prize-active' : '' }}">
                Pytanie {{ $step }}: {{ $prize }}
            </li>
        @endforeach
    </ul>
@endsection