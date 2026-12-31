<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Staff accounts must enrol before they can see participant data in production.
        if (app()->isProduction() && ! $user->hasTwoFactorEnabled()) {
            return redirect()->route('two-factor.setup');
        }

        if ($user->hasTwoFactorEnabled() && ! $request->session()->get('two_factor_verified', false)) {
            return redirect()->route('two-factor.challenge');
        }

        return $next($request);
    }
}
