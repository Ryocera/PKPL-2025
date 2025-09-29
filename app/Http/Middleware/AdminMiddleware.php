<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- BARIS BARU: Import Facade Auth
use Symfony\Component\HttpFoundation\Response; // <-- BARIS BARU: Untuk tipe Response

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response // <-- Tambahkan typing Response
    {
        // Pengecekan status login dan peran (role)
        if (Auth::check() && Auth::user()->role === 'admin') { // <-- Menggunakan Auth::check() untuk kejelasan
            return $next($request);
        }
        
        // Jika bukan admin, cegah akses (kode 403 Forbidden)
        abort(403, 'Unauthorized access. Only administrators are allowed.');
    }
}