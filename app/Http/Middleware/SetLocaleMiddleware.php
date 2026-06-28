<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    /**
     * Handle an incoming request. Set app locale from session when present.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locales = collect(config('app.application_locales'))->pluck('code')->toArray();
        $fallback = config('app.fallback_locale', 'en');

        // 1. Check Accept-Language header (primary for API)
        $headerLocale = $request->header('Accept-Language');
        if ($headerLocale && in_array($headerLocale, $locales, true)) {
            app()->setLocale($headerLocale);
            return $next($request);
        }

        // 2. Fallback to session or default
        $locale = session('locale', config('app.locale', $fallback));
        if (in_array($locale, $locales, true)) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
