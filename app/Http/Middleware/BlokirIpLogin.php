<?php

namespace App\Http\Middleware;

use App\Models\BlokirIp;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menolak halaman & proses login admin dari IP yang sudah diblokir.
 * Dipasang HANYA pada route login, jadi admin yang sudah masuk (sesi aktif)
 * tidak ikut terkunci kalau IP kantornya kebetulan terblokir.
 */
class BlokirIpLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (BlokirIp::sedangDiblokir($request->ip())) {
            return response()->view('admin.diblokir', ['ip' => $request->ip()], 403);
        }

        return $next($request);
    }
}