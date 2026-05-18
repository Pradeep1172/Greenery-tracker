<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->isAdmin()) {
            return $next($request);
        }

        if ($user->isPending()) {
            return redirect()->route('pending-approval');
        }

        if ($user->status === 'rejected') {
            return redirect()->route('rejected');
        }

        return $next($request);
    }
}
