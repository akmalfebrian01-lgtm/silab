<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Untuk permintaan latar belakang (lonceng, cek jadwal). Pesan dan isian form hanya bertahan satu
 * permintaan, jadi tanpa ini pesannya hilang kalau permintaan ini menyela sebelum halaman tampil.
 */
class PertahankanPesan
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->session()->reflash();

        return $next($request);
    }
}
