<?php

namespace App\Http\Middleware; // <--- PERHATIKAN BARIS INI (Wajib Ada)

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekLogin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login (punya session 'sudah_login')
        if (!session()->has('sudah_login')) {
            // Kalau belum, tendang ke halaman login
            return redirect()->route('login')->with('error', 'Eits, login dulu ya!');
        }

        return $next($request);
    }
}