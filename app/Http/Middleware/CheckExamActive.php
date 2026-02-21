<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CheckExamActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Jika user adalah pengajar, boleh akses (untuk simulator)
        if (auth()->check() && auth()->user()->role === 'pengajar') {
            return $next($request);
        }

        // Cek status ujian dari Cache (Default: false/mati jika tidak ada)
        $isExamActive = Cache::get('exam_mode_active', false);

        if (! $isExamActive) {
            // Jika request AJAX (misal dari form token), return JSON
            if ($request->expectsJson()) {
                 return response()->json(['message' => 'Sesi ujian sedang tidak aktif.'], 403);
            }

            // Jika akses halaman biasa, tampilkan halaman error/tunggu
            abort(503, 'Sesi Ujian Sedang Tidak Aktif. Silakan hubungi pengawas.');
        }

        return $next($request);
    }
}
