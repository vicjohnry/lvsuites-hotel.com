<?php

// namespace App\Http\Middleware;

// use Closure;
// use Illuminate\Http\Request;

// class PreventBackHistory
// {
//     public function handle(Request $request, Closure $next)
//     {
//         $response = $next($request);
//         return $response->header('Cache-Control','no-cache, no-store, max-age=0, must-revalidate')
//                         ->header('Pragma','no-cache')
//                         ->header('Expires','Sat, 01 Jan 1990 00:00:00 GMT');
//     }
// }

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PreventBackHistory
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Apply headers only if the response is a normal HTTP response (not streamed)
        if ($response instanceof Response) {
            $response->headers->set('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');
        }

        return $response;
    }
}

