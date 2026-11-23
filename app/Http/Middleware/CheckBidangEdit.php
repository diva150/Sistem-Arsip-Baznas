<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckBidangEdit
{
    /**
     * Handle an incoming request for modifying (create/update/delete) data in a bidang.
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

        if (!$user->canEditBidang($bidang)) {
            abort(403, "Anda hanya memiliki hak baca (monitoring), tidak memiliki kewenangan mengubah data Bidang {$bidang}.");
        }

        return $next($request);
    }
}
