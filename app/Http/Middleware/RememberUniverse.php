<?php

namespace App\Http\Middleware;

use App\Support\CurrentUniverse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Remembers the universe (Leña / PS5) of the last universe page visited, for shared pages. */
class RememberUniverse
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && $request->hasSession() && ($universe = CurrentUniverse::fromPath($request))) {
            $request->session()->put(CurrentUniverse::SESSION_KEY, $universe->value);
        }

        return $next($request);
    }
}
