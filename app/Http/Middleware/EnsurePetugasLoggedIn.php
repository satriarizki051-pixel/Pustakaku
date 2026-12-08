<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePetugasLoggedIn
{
    /**
     * Memastikan hanya petugas atau admin yang bisa mengakses.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['petugas', 'admin'])) {
            return redirect()->route('login', ['role' => 'petugas'])
                ->with('error', 'Silakan login sebagai Petugas terlebih dahulu.');
        }

        return $next($request);
    }
}
