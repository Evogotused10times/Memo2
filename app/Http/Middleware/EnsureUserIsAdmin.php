<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If the user is not logged in OR not an admin → redirect to landing page
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/'); // send them to landing page
        }

        return $next($request);
    }
}
