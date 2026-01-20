<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class PermissionMiddleware
{
    public function handle($request, Closure $next, string $permission)
    {
        $user = Auth::user();

        if (! $user || ! $user->hasPermission($permission)) {
            abort(403, 'Permission refusée.');
        }

        return $next($request);
    }
}
