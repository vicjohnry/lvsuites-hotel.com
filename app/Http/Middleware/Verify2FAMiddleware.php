<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Verify2FAMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && !session('two_factor_authenticated')) {
            return redirect()->route('two-factor.index');
        }

        return $next($request);
    }
}

