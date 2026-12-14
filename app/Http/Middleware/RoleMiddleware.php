<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  array ...$roles  Daftar role yang diizinkan
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login dulu');
        }

        if (!in_array($user->role, $roles)) {
            return abort(403, 'Akses ditolak');
        }

        return $next($request);
    }
}
