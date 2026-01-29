<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminOnly
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Jika belum login → redirect ke login
        if (!Auth::check()) {
            return redirect('/login')->with('error','Silakan login terlebih dahulu!');
        }

        // Jika user bukan admin → tolak akses
        if (Auth::user()->role !== 'admin') {
            return redirect('/')->with('error','Akses ditolak! Kamu bukan admin.');
        }

        return $next($request);
    }
}
