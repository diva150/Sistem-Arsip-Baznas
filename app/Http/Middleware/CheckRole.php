<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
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
        $user = $request->user();

        if (!$user || !$user->is_active) {
            abort(403, 'Akun Anda tidak aktif atau sesi telah berakhir.');
        }

        // Admin has superuser access
        if ($user->isAdmin()) {
            return $next($request);
        }

        if (!$user->role || !in_array($user->role->name, $roles)) {
            abort(403, 'Anda tidak memiliki hak akses untuk membuka halaman atau fitur ini.');
        }

        return $next($request);
    }
}
