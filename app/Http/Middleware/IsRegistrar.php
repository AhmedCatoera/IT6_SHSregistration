<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsRegistrar
{
    public function handle(Request $request, Closure $next): Response
    {
        $account = $request->user();
        if (! $account || ! $account->isRegistrar()) {
            abort(403);
        }

        return $next($request);
    }
}
