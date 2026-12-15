<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDepartmentAccess
{
    /**
     * Staff users must belong to a department; all module queries are then
     * scoped to that department so cross-department access is impossible.
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->session()->get('user.department_id') !== null, 403);

        return $next($request);
    }
}
