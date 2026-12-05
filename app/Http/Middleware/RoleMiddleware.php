<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Dipakai di route: ->middleware('role:admin') atau 'role:admin,customer'.
     * Pembatasan dilakukan di BACKEND, bukan hanya menyembunyikan tombol.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // 1. Belum login -> arahkan ke halaman login
        if (! $user) {
            return redirect()->route('login');
        }

        // 2. Sudah login tetapi role tidak sesuai -> 403 Forbidden
        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // 3. Role sesuai -> lanjutkan request ke controller
        return $next($request);
    }
}
