<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login dan is_admin = 1
        if (Auth::check() && Auth::user()->is_admin == 1) {
            return $next($request);
        }

        // Jika tidak, arahkan kembali ke halaman utama atau halaman login
        return redirect('/')->with('error', 'Akses ditolak. Hanya Admin yang diizinkan.');
    }
}