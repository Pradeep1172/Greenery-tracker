<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProposer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isProposer()) {
            abort(403, 'Only approved proposers can manage plantation events.');
        }

        return $next($request);
    }
}
