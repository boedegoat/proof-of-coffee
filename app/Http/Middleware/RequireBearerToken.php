<?php

namespace App\Http\Middleware;

use Closure;

class RequireBearerToken
{
    public function handle($request, Closure $next)
    {
        if (! $request->bearerToken()) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return $next($request);
    }
}
