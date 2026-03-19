<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  mixed ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
{
    $user = $request->user();

    // Handle "admin,employee" style input
    if (count($roles) === 1 && str_contains($roles[0], ',')) {
        $roles = explode(',', $roles[0]);
    }

    // Standardize for case-insensitive comparison
    $role = strtolower($user->role ?? '');
    $adminLevel = strtolower($user->admin_level ?? 'none');
    $allowedRoles = array_map('strtolower', $roles);

    // 🧠 Logic:
    // Allow if:
    //   - user role is directly allowed, OR
    //   - user is admin with any valid admin_level
    if (
        !$user ||
        (!in_array($role, $allowedRoles) &&
         !($role === 'admin' && $adminLevel !== 'none'))
    ) {
        abort(403, 'Unauthorized action.');
    }

    return $next($request);
}


}
