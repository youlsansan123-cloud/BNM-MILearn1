<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $roles = explode('|', $role);

        if (! in_array(auth()->user()->role, $roles, true)) {
            abort(403, 'Acces non autorise');
        }

        return $next($request);
    }
}
