<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!Auth::check() || Auth::user()->role !== $role) {
            if (Auth::check()) {
                // Redirect ke dashboard sesuai role
                if (Auth::user()->role === 'petugas') {
                    return redirect()->route('petugas.dashboard');
                } else {
                    return redirect()->route('anggota.dashboard');
                }
            }
            return redirect()->route('login');
        }

        return $next($request);
    }
}
