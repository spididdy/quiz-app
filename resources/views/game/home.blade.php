@extends('game.layout')

@section('content')
    <div style="text-align: center; padding: 30px 15px;">
        <h1 style="color: #fbbf24; font-size: 2.2rem; margin-bottom: 10px; letter-spacing: 1px;">
            MILIONERZY
        </h1>
        <p style="color: #cbd5e1; font-size: 1.1rem; max-width: 520px; margin: 0 auto 28px auto; line-height: 1.5;">
            Sprawdź swoją wiedzę w 5-stopniowej rozgrywce, wykorzystaj koła ratunkowe i zawalcz o wirtualny milion złotych.
        </p>

        <a href="{{ route('categories.index') }}" class="btn" style="font-size: 1.1rem; padding: 14px 36px; border-radius: 30px;">
            Rozpocznij grę
        </a>
    </div>
@endsection