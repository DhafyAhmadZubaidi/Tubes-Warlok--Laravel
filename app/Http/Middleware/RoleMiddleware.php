<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request and verify user role + verification status.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (! $user->isApproved()) {
            $status = $user->status_verifikasi;
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $pesan = $status === 'rejected'
                ? 'Akun Anda sedang dinonaktifkan oleh Admin.'
                : 'Akun Anda masih menunggu verifikasi dari Admin.';

            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $pesan], 403);
            }

            return redirect()->route('login')->withErrors(['username' => $pesan]);
        }

        if (! empty($roles) && ! in_array($user->role, $roles, true)) {
            abort(403, 'Peran ' . strtoupper($user->role) . ' tidak memiliki hak akses untuk membuka halaman ini.');
        }

        return $next($request);
    }
}
