<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSiswaLoggedIn
{
    /**
     * Memastikan hanya siswa yang login dengan sesi aktif yang bisa mengakses.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('siswa_id')) {
            return redirect()->route('login', ['role' => 'siswa'])
                ->with('error', 'Silakan login dengan NIS dan PIN Siswa Anda.');
        }

        return $next($request);
    }
}
