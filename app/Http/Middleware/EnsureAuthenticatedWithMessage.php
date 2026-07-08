<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureAuthenticatedWithMessage
{
    public function handle(Request $request, Closure $next, string $message = 'Debes iniciar sesión para continuar.')
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('warning', $message);
        }

        return $next($request);
    }
}
