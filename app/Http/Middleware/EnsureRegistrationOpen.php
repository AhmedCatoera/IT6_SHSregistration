<?php

namespace App\Http\Middleware;

use App\Models\SchoolYear;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRegistrationOpen
{
    public function handle(Request $request, Closure $next): Response
    {
        $open = SchoolYear::query()
            ->where('is_active', true)
            ->where('registration_start', '<=', now())
            ->where('registration_end', '>=', now())
            ->exists();

        if (! $open) {
            abort(403, 'Registration is currently closed.');
        }

        return $next($request);
    }
}
