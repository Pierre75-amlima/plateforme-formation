<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AllowAdminOrApprenant
{
    /**
     * Handle an incoming request.
     * Allow access if user is authenticated as apprenant OR as admin (web guard with 'Administrateur' role)
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if authenticated as apprenant
        if (Auth::guard('apprenants')->check()) {
            return $next($request);
        }

        // Check if authenticated as admin (web guard with 'Administrateur' role)
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            if ($user && method_exists($user, 'hasRole') && $user->hasRole('Administrateur')) {
                return $next($request);
            }
        }

        // If neither, deny access
        abort(403, 'Accès refusé. Vous devez être apprenant ou administrateur.');
    }
}
