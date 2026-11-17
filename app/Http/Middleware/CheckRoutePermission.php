<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class CheckRoutePermission
{
    protected array $exempt = [
        'backend.dashboard',
        'backend.logout',
    ];

    public function handle(Request $request, Closure $next)
    {
        $routeName = $request->route()?->getName();

        if (!$routeName || in_array($routeName, $this->exempt)) {
            return $next($request);
        }

        $user = auth()->user();

        if (!$user) {
            abort(403);
        }

        // super-admin shob kichu korte parbe
        if ($user->hasRole('super-admin')) {
            return $next($request);
        }

        // ei route er jonno kono permission record na thakle, block na kore allow
        if (!Permission::where('name', $routeName)->exists()) {
            return $next($request);
        }

        if (!$user->can($routeName)) {
            return redirect()
                ->route('backend.dashboard')
                ->with('error', 'এই কাজটি করার অনুমতি আপনার নেই।');
        }

        return $next($request);
    }
}
