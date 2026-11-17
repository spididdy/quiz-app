<?php

namespace App\Http\Middleware;

use App\Models\Category;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckCategoryAccess
{
    // Weryfikacja istnienia kategorii w bazie i logowanie wejść
    public function handle(Request $request, Closure $next): Response
    {
        $categoryId = $request->route('id');
        Log::info("Próba wejścia do gry dla kategorii ID: {$categoryId}");

        if (!Category::where('id', $categoryId)->exists()) {
            return redirect('/kategorie');
        }

        return $next($request);
    }
}