<?php

namespace App\Livewire\Auth;

use App\Services\TwoFactorService;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class TwoFactorChallengePage extends Component
{
    public string $code = '';
    public bool $useRecovery = false;

    public function verify(TwoFactorService $twoFactor)
    {
        $this->validate([
            'code' => 'required|string|min:6',
        ]);

        $user = auth()->user();
        $key = '2fa|'.$user->id;
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('code', 'Terlalu banyak percobaan. Coba lagi sebentar.');

            return;
        }
        RateLimiter::hit($key, 300);

        $ok = $this->useRecovery
            ? $twoFactor->consumeRecoveryCode($user, $this->code)
            : $twoFactor->verifyCode((string) $user->two_factor_secret, $this->code);

        if (! $ok) {
            $this->addError('code', 'Kode autentikasi dua faktor tidak valid.');

            return;
        }

        RateLimiter::clear($key);
        session()->put('two_factor_verified', true);

        return redirect()->route($user->role->dashboardRoute());
    }

    public function render()
    {
        return view('livewire.auth.two-factor-challenge-page');
    }
}
