<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckCategoryAccess
{
    // Weryfikacja istnienia kategorii i logowanie wejść do gry
    public function handle(Request $request, Closure $next): Response
    {
        $categoryId = $request->route('id');
        Log::info("Próba wejścia do gry dla kategorii ID: {$categoryId}");

        if (!in_array($categoryId, ['1', '2'])) {
            return redirect('/kategorie');
        }

        return $next($request);
    }
}