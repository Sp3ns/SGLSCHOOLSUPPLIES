<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * RoleMiddleware - Restricts routes to specific user roles.
 * Usage in routes: ->middleware('role:admin')
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        // Check if user is authenticated and has the required role
        if (!$request->user() || $request->user()->role !== $role) {
            abort(403, 'Unauthorized. You do not have permission to access this page.');
        }

        return $next($request);
    }
}
