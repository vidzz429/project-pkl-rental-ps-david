<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PeriksaPeran
{
    public function handle(Request $request, Closure $next, string ...$peranDiizinkan): Response
    {
        $pengguna = $request->user();

        if (!$pengguna) {
            return redirect()->route('login');
        }

        // Periksa status akun
        if (!$pengguna->aktif) {
            abort(403, 'Akun Anda sedang dinonaktifkan.');
        }

        // Owner memiliki akses ke seluruh halaman
        if ($pengguna->peran === 'owner') {
            return $next($request);
        }

        // Periksa apakah peran pengguna diizinkan
        if (in_array($pengguna->peran, $peranDiizinkan, true)) {
            return $next($request);
        }

        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}