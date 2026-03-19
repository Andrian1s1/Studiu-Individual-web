<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (! $user || ! ($user->is_admin ?? false)) {
            abort(403, 'Acces interzis: necesită privilegii de administrator.');
        }

        return $next($request);
    }
}
