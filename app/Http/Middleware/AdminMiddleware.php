<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * AdminMiddleware
 * 
 * Ensures only users with 'admin' role can access admin routes.
 * Redirects non-admin users to their appropriate dashboard.
 */
class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the authenticated user has admin role
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Redirect non-admin users with an error message
        return redirect()->route('dashboard')
            ->with('error', 'Access denied. Admin privileges required.');
    }
}
