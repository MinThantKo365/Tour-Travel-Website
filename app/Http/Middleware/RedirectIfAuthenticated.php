<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $role = Auth::user()->role;

            return match ($role) {
                'admin', 'super_admin' => redirect('/admin'),
                'user' => redirect('/home'),
                'guide' => redirect('/dg-index-page'),
                'driver' => redirect('/dg-index-page'),
                default => redirect('/home'),
            };
        }

        return $next($request);
    }
}
