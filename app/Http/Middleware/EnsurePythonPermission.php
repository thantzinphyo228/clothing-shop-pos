<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePythonPermission
{
    public function handle(
        Request $request,
        Closure $next,
        string $permission
    ): Response {

        $user = $request->session()->get('python_user');

        if (!$user) {
            return redirect()->route('login');
        }

        $permissions = $user['permissions'] ?? [];

        $hasPermission = collect($permissions)->contains(
            function ($item) use ($permission) {
                return ($item['name'] ?? null) === $permission;
            }
        );

        if (!$hasPermission) {
            abort(403, 'You do not have permission to perform this action.');
        }

        return $next($request);
    }
}
