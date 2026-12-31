<?php

namespace App\Livewire\Auth;

use App\Services\TwoFactorService;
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
        $ok = $this->useRecovery
            ? $twoFactor->consumeRecoveryCode($user, $this->code)
            : $twoFactor->verifyCode((string) $user->two_factor_secret, $this->code);

        if (! $ok) {
            $this->addError('code', 'Kode autentikasi dua faktor tidak valid.');

            return;
        }

        session()->put('two_factor_verified', true);

        return redirect()->route($user->role->dashboardRoute());
    }

    public function render()
    {
        return view('livewire.auth.two-factor-challenge-page');
    }
}
