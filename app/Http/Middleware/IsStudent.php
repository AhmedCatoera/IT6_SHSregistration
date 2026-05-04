<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsStudent
{
    public function handle(Request $request, Closure $next): Response
    {
        $account = $request->user();
        if (! $account || ! $account->isStudent()) {
            abort(403);
        }

        return $next($request);
    }
}
