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
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
{

    if (!auth()->check()) {

        abort(401);

    }


    if (auth()->user()->role !== $role) {

        abort(403);

    }


    try {

    return $next($request);

} catch (\Exception $e) {

    dd($e->getMessage());

}
}
}
