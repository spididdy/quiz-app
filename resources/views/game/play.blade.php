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
        <hr style="border-color: rgba(243, 156, 18, 0.25); margin: 25px 0;">
    <h4 style="text-align: center; margin-bottom: 12px; color: #cbd5e1;">Drabinka nagród:</h4>
    <div style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap;">
        @foreach ($prizes as $step => $prize)
            <div style="
                padding: 8px 14px;
                border-radius: 20px;
                font-size: 0.9rem;
                border: 1px solid {{ $step === $questionNumber ? '#f39c12' : 'rgba(58, 80, 107, 0.8)' }};
                background: {{ $step === $questionNumber ? '#f39c12' : 'rgba(11, 19, 43, 0.85)' }};
                color: {{ $step === $questionNumber ? '#0b132b' : '#cbd5e1' }};
                font-weight: {{ $step === $questionNumber ? '700' : '400' }};
            ">
                {{ $step }}. {{ $prize }}
            </div>
        @endforeach
    </div>
    </ul>
@endsection