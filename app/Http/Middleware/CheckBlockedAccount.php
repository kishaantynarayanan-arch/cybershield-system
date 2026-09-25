<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckBlockedAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            auth()->check() &&
            auth()->user()->role == 'employee' &&
            auth()->user()->status == 'Blocked'
        ) {
            return redirect()->route('account.blocked');
        }

        return $next($request);
    }
}