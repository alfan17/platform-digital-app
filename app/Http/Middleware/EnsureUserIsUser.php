<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            // Jika belum login, redirect ke halaman login user
            return redirect()->route('user.login')
                ->with('error', 'Anda harus login terlebih dahulu.');
        }

        // Cek apakah user memiliki role 'user' (bukan admin)
        $user = Auth::user();

        // Jika user memiliki role 'admin' (role === 1), redirect ke admin dashboard
        // Karena admin tidak boleh akses halaman user
        if ($user->role == 1) {
            return redirect()->route('dashboard');
            // ->with('error', 'Akses ditolak. Halaman ini khusus untuk user biasa.');
        }

        // Jika role adalah 'user' (role !== 1) atau null, izinkan akses
        return $next($request);
    }
}
