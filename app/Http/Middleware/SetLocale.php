<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = ['id', 'en'];

        if ($request->has('lang') && in_array($request->query('lang'), $supported, true)) {
            $request->session()->put('locale', $request->query('lang'));
        }

        $locale = $request->session()->get('locale')
            ?? $request->user()?->locale
            ?? config('app.locale', 'id');

        if (! in_array($locale, $supported, true)) {
            $locale = 'id';
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
