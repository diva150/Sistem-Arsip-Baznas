<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckBidangAccess
{
    /**
     * Handle an incoming request for reading/viewing a bidang.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $bidang ('1', '2', '3', '4')
     */
    public function handle(Request $request, Closure $next, string $bidang): Response
    {
        $user = $request->user();

        if (!$user || !$user->is_active) {
            abort(403, 'Akun Anda tidak aktif atau belum login.');
        }

        if (!$user->canAccessBidang($bidang)) {
            abort(403, "Anda tidak memiliki kewenangan melihat arsip Bidang {$bidang}.");
        }

        $actionMethod = $request->route()?->getActionMethod();
        if ((!$request->isMethodSafe() || in_array($actionMethod, ['create', 'edit', 'editBaris'], true)) && !$user->canEditBidang($bidang)) {
            abort(403, "Anda hanya memiliki hak baca (monitoring), tidak memiliki kewenangan mengubah data Bidang {$bidang}.");
        }

        return $next($request);
    }
}
