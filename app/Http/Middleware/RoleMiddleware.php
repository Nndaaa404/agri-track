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
     * Usage: ->middleware('role:admin') or ->middleware('role:guru,admin')
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403);
        }

        $allowedRoles = collect($roles)
            ->flatMap(fn ($r) => explode(',', (string) $r))
            ->map(fn ($r) => trim($r))
            ->filter()
            ->values();

        if ($allowedRoles->isEmpty()) {
            return $next($request);
        }

        if (!in_array($user->role, $allowedRoles->all(), true)) {
            if ($request->expectsJson()) {
                abort(403);
            }

            if ($request->isMethod('get')) {
                return redirect()->route($this->defaultRouteForRole((string) $user->role));
            }

            abort(403);
        }

        return $next($request);
    }

    private function defaultRouteForRole(string $role): string
    {
        return match ($role) {
            'siswa' => 'aktivitas.index',
            'guru' => 'greenhouse.index',
            default => 'dashboard',
        };
    }
}
