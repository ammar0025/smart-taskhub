<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserCanAssignTasks
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->user()->canAssignTasks()) {
            abort(403, 'You do not have permission to assign tasks.');
        }

        return $next($request);
    }
}

