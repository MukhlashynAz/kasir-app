<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user) {
            abort(403);
        }

        // Super Admin tidak dianggap sebagai user tenant.
        if ($user->role === 'super_admin') {
            abort(403);
        }

        // User tenant wajib memiliki business_id.
        if (!$user->business_id) {
            abort(403);
        }

        // Business harus tersedia dan aktif.
        if (!$user->business || $user->business->status !== 'active') {
            abort(403);
        }

        return $next($request);
    }
}