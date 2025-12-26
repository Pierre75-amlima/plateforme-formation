<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DebugRoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role = null)
    {
        $user = Auth::user();
        
        Log::debug('=== DebugRoleMiddleware ===', [
            'path' => $request->path(),
            'user_id' => $user ? $user->id : 'null',
            'user_email' => $user ? $user->email : 'null',
            'user_class' => $user ? get_class($user) : 'null',
            'requested_role' => $role,
            'user_roles' => $user ? $user->getRoleNames()->toArray() : [],
            'user_hasRole' => $user ? $user->hasRole($role) : false,
            'user_hasAnyRole' => $user ? $user->hasAnyRole([$role]) : false,
            'guard' => Auth::getDefaultDriver(),
        ]);
        
        return $next($request);
    }
}
