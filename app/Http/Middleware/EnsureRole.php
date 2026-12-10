<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! in_array($role, ['admin', 'user'], true)) {
            abort(403);
        }

        $activeRole = $request->session()->get('role');

        if ($activeRole === $role) {
            return $next($request);
        }

        if (! in_array($activeRole, ['admin', 'user'], true)) {
            return redirect()->route('role.select');
        }

        return $activeRole === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }
}
