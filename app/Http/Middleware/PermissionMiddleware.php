<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     * Usage: permission:slug.name
     */
    public function handle(Request $request, Closure $next, string $slug): Response
    {
        $user = $request->user();
        if (!$user || !$user->hasPermission($slug)) {
            abort(403, 'Anda tidak memiliki akses');
        }
        return $next($request);
    }
}