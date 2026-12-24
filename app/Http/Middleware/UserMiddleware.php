<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // If user is not logged in (just in case)
        if (!Auth::check()) {
             return redirect('/error-401');
        }

        // If user role is admin or superAdmin, allow
        if (in_array(Auth::user()->role, ['admin', 'super_admin'])) {
            return $next($request);
        }

        // Otherwise redirect (logged in but not admin)
        return redirect('/error-401');
    }
}
