<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = 'en';

        // Get language from logged-in user's account
        if (auth()->check() && auth()->user()->language) {

            $locale = auth()->user()->language;

        }
        // Otherwise get language from session
        elseif (session()->has('locale')) {

            $locale = session('locale');

        }

        // Only allow English and Malay
        if (!in_array($locale, ['en', 'ms'])) {

            $locale = 'en';

        }

        // Set Laravel application language
        app()->setLocale($locale);

        return $next($request);
    }
}