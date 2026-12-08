<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Milionerzy — Quiz</title>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #050814;
            background-image: url('/images/studio-bg.svg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #ffffff;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .container {
            max-width: 860px;
            margin: 35px auto;
            background: rgba(16, 26, 56, 0.62);
            backdrop-filter: blur(12px);
            padding: 28px 32px;
            border-radius: 14px;
            border: 1px solid rgba(243, 156, 18, 0.35);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.65);
        }

        nav {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            align-items: center;
            padding-bottom: 14px;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(243, 156, 18, 0.25);
        }

        nav a {
            color: #f39c12;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.98rem;
            transition: color 0.2s ease;
        }

        nav a:hover {
            color: #fbbf24;
            text-decoration: underline;
        }

        .category-card {
            background: rgba(11, 19, 43, 0.85);
            border: 1px solid rgba(58, 80, 107, 0.8);
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 14px;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .category-card:hover {
            border-color: #f39c12;
        }

        .category-card h3 {
            margin-top: 0;
            margin-bottom: 6px;
            color: #fbbf24;
        }

        .question-box {
            background: linear-gradient(180deg, rgba(11, 19, 43, 0.92) 0%, rgba(20, 33, 61, 0.92) 100%);
            border: 2px solid #f39c12;
            border-radius: 12px;
            padding: 20px 24px;
            margin: 20px 0;
            text-align: center;
            box-shadow: 0 0 20px rgba(243, 156, 18, 0.15);
        }

        .question-box h3 {
            margin: 0;
            font-size: 1.25rem;
            line-height: 1.4;
        }

        .answers-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 20px;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        @media (max-width: 640px) {
            .categories-grid {
                grid-template-columns: 1fr;
    }
}

        @media (max-width: 640px) {
            .answers-grid {
                grid-template-columns: 1fr;
            }
        }

        .answer-box {
            width: 100%;
            text-align: left;
            padding: 14px 18px;
            background: rgba(11, 19, 43, 0.9);
            color: #ffffff;
            border: 1.5px solid #f39c12;
            border-radius: 30px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .answer-box:hover {
            background: #f39c12;
            color: #0b132b;
            font-weight: 600;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(243, 156, 18, 0.45);
        }

        .answer-box:hover .answer-letter {
            color: #0b132b;
        }

        .answer-letter {
            color: #f39c12;
            font-weight: 700;
            margin-right: 6px;
        }

        .btn {
            display: inline-block;
            padding: 10px 18px;
            background: #f39c12;
            color: #0b132b;
            font-weight: 700;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn:hover:not(:disabled) {
            background: #fbbf24;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(243, 156, 18, 0.35);
        }

        .prize-active {
            color: #f39c12;
            font-weight: 700;
        }
        
        label {
            display: block;
            font-weight: 700;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 16px;
            border-radius: 6px;
            border: 1px solid #3a506b;
            background: #0b132b;
            color: #ffffff;
            box-sizing: border-box;
            font-size: 0.95rem;
        }

        select option {
            background: #0b132b;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <a href="{{ url('/') }}">Strona główna</a>
            <a href="{{ url('/kategorie') }}">Kategorie</a>
            <a href="{{ route('questions.create') }}">+ Dodaj pytanie</a>
            <a href="{{ route('questions.index') }}">Baza pytań</a>
        </nav>

        @yield('content')
    </div>
</body>
</html>