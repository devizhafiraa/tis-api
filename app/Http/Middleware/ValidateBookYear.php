<?php

namespace App\Http\Middleware;

use Closure;

class ValidateBookYear
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        // ambil parameter year dari URL atau query
        $year = $request->year ?? $request->input('year');

        if ($year) {
            if ($year < 1900 || $year > date('Y')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid book year'
                ], 400);
            }
        }

        return $next($request);
    }
}