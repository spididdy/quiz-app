@extends('game.layout')

@section('content')
    @php
        $accentColor = $won ? '#fbbf24' : '#f87171';
        $borderColor = $won ? 'rgba(243, 156, 18, 0.6)' : 'rgba(248, 113, 113, 0.45)';
        $glowColor   = $won ? 'rgba(243, 156, 18, 0.18)' : 'rgba(248, 113, 113, 0.12)';
    @endphp

    <div style="text-align: center; padding: 20px 10px;">
        <span style="
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: {{ $accentColor }};
            border: 1px solid {{ $borderColor }};
            background: rgba(11, 19, 43, 0.85);
            margin-bottom: 14px;
        ">
            {{ $won ? 'ZWYCIĘSTWO' : 'KONIEC GRY' }}
        </span>

        <h1 style="color: {{ $accentColor }}; font-size: 2rem; margin: 0 0 10px 0;">
            {{ $won ? 'Gratulacje! Wygrywasz!' : 'Niestety, błędna odpowiedź!' }}
        </h1>

        <p style="color: #cbd5e1; font-size: 1rem; margin: 0 0 24px 0;">
            Kategoria: <strong style="color: #ffffff;">{{ $category->name }}</strong>
        </p>

        <div style="
            max-width: 440px;
            margin: 0 auto 28px auto;
            padding: 22px 24px;
            border-radius: 14px;
            background: linear-gradient(180deg, rgba(11, 19, 43, 0.92) 0%, rgba(20, 33, 61, 0.92) 100%);
            border: 2px solid {{ $borderColor }};
            box-shadow: 0 0 25px {{ $glowColor }};
        ">
            <div style="font-size: 0.9rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px;">
                Twoja końcowa wygrana
            </div>
            <div style="font-size: 2.2rem; font-weight: 800; color: {{ $accentColor }};">
                {{ $prize }}
            </div>
        </div>

        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('categories.index') }}" class="btn" style="padding: 12px 26px; border-radius: 30px;">
                Zagraj ponownie
            </a>
            <a href="{{ url('/') }}" class="btn" style="padding: 12px 26px; border-radius: 30px; background: #334155; color: #ffffff;">
                Strona główna
            </a>
        </div>
    </div>
@endsection