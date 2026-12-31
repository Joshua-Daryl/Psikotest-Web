<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use App\Models\User;
use App\Enums\UserRole;
use App\Http\Middleware\EnsureOtpVerified;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureTwoFactorVerified;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Livewire actions skip route middleware unless listed here: without this a
        // deactivated or demoted account keeps acting from an already open page.
        Livewire::addPersistentMiddleware([
            EnsureRole::class,
            EnsureOtpVerified::class,
            EnsureTwoFactorVerified::class,
        ]);

        if (config('app.env') === 'production' && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Gate::before(function (User $user, string $ability) {
            if ($user->role === UserRole::SUPER_ADMIN) {
                return true;
            }

            return null;
        });

        Gate::define('manage-system', fn (User $user) => $user->role === UserRole::SUPER_ADMIN);
        Gate::define('manage-operations', fn (User $user) => in_array($user->role, [UserRole::SUPER_ADMIN, UserRole::ADMIN], true));
        Gate::define('manage-finance', fn (User $user) => in_array($user->role, [UserRole::SUPER_ADMIN, UserRole::ADMIN, UserRole::FINANCE], true));
        Gate::define('review-results', fn (User $user) => in_array($user->role, [UserRole::SUPER_ADMIN, UserRole::PSYCHOLOGIST], true));
        Gate::define('manage-partner', fn (User $user) => in_array($user->role, [UserRole::SUPER_ADMIN, UserRole::PARTNER], true));

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('otp', function (Request $request) {
            return Limit::perMinute(3)->by($request->input('identifier', $request->ip()));
        });

        RateLimiter::for('verify-doc', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });
    }
}
