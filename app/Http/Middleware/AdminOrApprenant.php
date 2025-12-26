<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminOrApprenant
{
    /**
     * Handle an incoming request.
     * Allow access ONLY if the authenticated user is either:
     * - an "admin" (guard: admins)
     * - or an "apprenant" (guard: apprenants)
     * Otherwise, redirect to login with an error message.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if authenticated as apprenant
        if (Auth::guard('apprenants')->check()) {
            return $next($request);
        }

        // Check if authenticated as admin (web guard and has admin status)
        if (Auth::guard('web')->check() && Auth::guard('web')->user()->formateur_status === 'admin') {
            return $next($request);
        }

        // If neither, redirect to login with error
        return redirect('/login')->with('error', 'Accès refusé. Vous devez être administrateur ou apprenant.');
    }
}
