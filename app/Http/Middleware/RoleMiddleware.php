<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        if (! in_array($request->user()->role, $roles, true)) {
            abort(403, 'You are not allowed to access this page.');
        }

        return $next($request);
    }
}
