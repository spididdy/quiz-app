@extends('game.layout')

@section('content')
    <h2>Kategoria: {{ $category->name }}</h2>
    <p>Pytanie nr {{ $questionNumber }} z {{ count($prizes) }} — gramy o: <strong>{{ $currentPrize }}</strong></p>

    <div style="background: #0b132b; padding: 15px; border-radius: 6px; margin: 20px 0;">
        <h3>{{ $question->content }}</h3>
    </div>

    @php
        $answers = ['A' => $question->option_a, 'B' => $question->option_b, 'C' => $question->option_c, 'D' => $question->option_d];
    @endphp

    <form method="POST" action="{{ route('game.answer', ['id' => $category->id, 'level' => $questionNumber]) }}">
        @csrf
        <input type="hidden" name="question_id" value="{{ $question->id }}">
        @foreach ($answers as $letter => $answerText)
            <button type="submit" name="answer" value="{{ $letter }}" class="answer-box">
                <strong>{{ $letter }}:</strong> {{ $answerText }}
            </button>
        @endforeach
    </form>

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