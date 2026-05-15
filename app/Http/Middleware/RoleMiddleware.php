<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Mencegah pengguna mengakses rute yang tidak sesuai rolenya.
     * Contoh: Pembeli tidak bisa menjebol masuk ke URL /dashboard (Admin Only)
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Jika pengguna belum login, tendang ke halaman login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Jika role pengguna tidak sesuai, tolak akses & kirim ke halaman utama
        if (auth()->user()->role !== $role) {
            abort(403, 'Akses Ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
