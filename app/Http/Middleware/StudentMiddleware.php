<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * StudentMiddleware
 * 
 * Ensures only users with 'student' role can access student routes.
 * Redirects non-student users to their appropriate dashboard.
 */
class StudentMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the authenticated user has student role
        if (auth()->check() && auth()->user()->role === 'student') {
            return $next($request);
        }

        // Redirect non-student users with an error message
        return redirect()->route('admin.dashboard')
            ->with('error', 'Access denied. Student account required.');
    }
}
