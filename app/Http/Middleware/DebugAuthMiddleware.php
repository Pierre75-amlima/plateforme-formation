<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DebugAuthMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        Log::debug('=== DebugAuthMiddleware (BEFORE AUTH) ===', [
            'path' => $request->path(),
            'method' => $request->method(),
            'Auth::check()' => Auth::check(),
            'Auth::user()' => Auth::user() ? Auth::user()->email : 'null',
            'Session ID' => $request->getSession()->getId(),
            'Session data keys' => array_keys($request->getSession()->all()),
        ]);
        
        return $next($request);
    }
}
