<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PermissionMiddleware
{
    public function handle($request, \Closure $next, string $permission)
    {
        $user = auth()->user();

        // Super Admin selalu boleh
        if ($user->is_super_admin) {
            return $next($request);
        }

        if (!$user->hasPermission($permission)) {
            abort(403);
        }

        return $next($request);
    }

}
