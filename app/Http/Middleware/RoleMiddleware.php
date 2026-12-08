<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Pastikan pengguna sudah login
        if (!auth()->check()) {
            abort(403, 'Anda harus login terlebih dahulu.');
        }

        // Ambil role dari tabel users
        $userRole = auth()->user()->role;

        // Periksa apakah role pengguna diizinkan
        if (!in_array($userRole, $roles)) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        return $next($request);
    }
}
