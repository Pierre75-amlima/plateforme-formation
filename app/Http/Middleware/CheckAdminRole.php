<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckAdminRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        // Log state for debugging role issues
        try {
            $userRoles = $user ? $user->getRoleNames()->toArray() : [];
        } catch (\Throwable $e) {
            $userRoles = ['error_getting_roles' => $e->getMessage()];
        }

        Log::debug('CheckAdminRole invoked', [
            'path' => $request->path(),
            'method' => $request->method(),
            'auth_check' => Auth::check(),
            'auth_id' => Auth::id(),
            'user_exists' => $user ? true : false,
            'user_email' => $user ? $user->email : null,
            'user_roles' => $userRoles,
            'hasRole_method_exists' => $user ? method_exists($user, 'hasRole') : false,
            'session_id' => $request->getSession() ? $request->getSession()->getId() : null,
            'cookies' => $request->cookies->all(),
        ]);

        // Vérifier si l'utilisateur est authentifié
        if (!$user) {
            abort(401, 'Unauthorized');
        }

        // Vérifier le rôle (déclenche le 403 si échoue)
        try {
            $has = $user->hasRole('Administrateur');
        } catch (\Throwable $e) {
            Log::error('CheckAdminRole - error calling hasRole', ['exception' => $e->getMessage()]);
            abort(500, 'Erreur serveur lors de la vérification des rôles.');
        }

        if (!$has) {
            abort(403, 'User does not have the right roles.');
        }
        
        return $next($request);
    }
}
