<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PeranMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$peran
     */
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        // Cek apakah user sudah login
        if (!session()->has('peran')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil peran dari session
        $userPeran = session('peran');

        // Cek apakah peran user sesuai dengan yang diizinkan
        if (!in_array($userPeran, $peran)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
