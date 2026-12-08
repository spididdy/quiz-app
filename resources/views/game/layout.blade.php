<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Milionerzy - Quiz</title>
    <style>
        body { font-family: Arial, sans-serif; background: #0b132b; color: #ffffff; margin: 0; padding: 20px; }
        .container { max-width: 700px; margin: 40px auto; background: #1c2541; padding: 30px; border-radius: 10px; border: 2px solid #3a506b; }
        nav { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #3a506b; }
        nav a { color: #f6ae2d; text-decoration: none; margin-right: 15px; font-weight: bold; }
        .btn { display: inline-block; background: #f6ae2d; color: #0b132b; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold; margin-top: 10px; border: none; cursor: pointer; }
        .answer-box { display: block; width: 100%; text-align: left; background: #0b132b; border: 1px solid #f6ae2d; color: #fff; padding: 12px; margin: 10px 0; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 16px; }
        .answer-box:hover { background: #3a506b; }
        .prize-active { color: #f6ae2d; font-weight: bold; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #3a506b; background: #0b132b; color: #fff; box-sizing: border-box; }
        .alert-error { background: #7f1d1d; border: 1px solid #ef4444; padding: 10px; border-radius: 6px; margin-bottom: 15px; }
        .alert-success { background: #14532d; border: 1px solid #22c55e; padding: 10px; border-radius: 6px; margin-bottom: 15px; }
    </style>

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>
<body>
    <div class="container">
        <nav>
            <a href="{{ route('home') }}">Strona główna</a>
            <a href="{{ route('categories.index') }}">Kategorie</a>
            <a href="{{ route('questions.create') }}">+ Dodaj pytanie</a>
            <a href="{{ route('questions.index') }}">Baza pytań</a>
        </nav>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>