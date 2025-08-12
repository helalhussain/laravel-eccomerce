<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(auth('admin')->check()) {
            foreach (auth('admin')->user()->role->permissions as $permission) {
                Gate::define($permission, function (Admin $admin) use ($permission) {
                    return $admin->hasPermission($permission);
                });
            }
        }
        return $next($request);
    }
}
