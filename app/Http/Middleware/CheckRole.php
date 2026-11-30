<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Cek apakah role user saat ini terdaftar pada parameter middleware
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Jika tidak berhak, arahkan ke dashboard masing-masing sesuai perannya
        $redirectUrl = match ($user->role) {
            'admin' => '/admin/dashboard',
            'logistics_operator' => '/operator/dashboard',
            'customer' => '/customer/dashboard',
            default => '/login',
        };

        return redirect($redirectUrl)->with('error', 'Akses ditolak: Anda tidak memiliki izin untuk mengakses halaman tersebut.');
    }
}
