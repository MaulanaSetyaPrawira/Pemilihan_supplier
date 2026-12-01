<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePemilik
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isPemilik()) {
            abort(403, 'Akses ditolak karena akun Anda tidak memiliki hak akses Pemilik untuk mengubah pengaturan kriteria dan bobot.');
        }

        return $next($request);
    }
}
