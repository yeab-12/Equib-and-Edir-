<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoRoleAccess
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $role = session('demo_role', 'super_admin');
        if (! in_array($role, $roles, true)) {
            abort(403, __('You do not have access to this page.'));
        }

        return $next($request);
    }
}
