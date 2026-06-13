<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'You must log in to access this page.');
        }

        if ($user->hasPermission($permission)) {
            return $next($request);
        }

        abort(403, 'Unauthorized. Missing required permission: ' . $permission);
    }
}
