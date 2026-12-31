<?php

namespace App\Livewire\Auth;

use App\Services\TwoFactorService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class TwoFactorSetupPage extends Component
{
    #[Locked]
    public string $secret = '';
    public string $otpAuthUri = '';
    public string $confirmCode = '';
    public array $recoveryCodes = [];
    public string $message = '';

    public function mount(TwoFactorService $twoFactor): void
    {
        $user = auth()->user();
        if ($this->needsChallenge()) {
            $this->redirectRoute('two-factor.challenge');

            return;
        }

        if (! $user->two_factor_secret) {
            $this->secret = $twoFactor->generateSecret();
            $user->forceFill(['two_factor_secret' => $this->secret])->save();
        } else {
            $this->secret = (string) $user->two_factor_secret;
        }

        $this->otpAuthUri = $twoFactor->getOtpAuthUri($user, $this->secret);
        $this->recoveryCodes = $user->two_factor_recovery_codes ?? [];
    }

    public function enable(TwoFactorService $twoFactor): void
    {
        abort_if($this->needsChallenge(), 403);
        $this->validate(['confirmCode' => 'required|digits:6']);

        if (! $twoFactor->verifyCode($this->secret, $this->confirmCode)) {
            $this->addError('confirmCode', 'Kode TOTP tidak cocok. Periksa jam perangkat Anda.');

            return;
        }

        $codes = $twoFactor->generateRecoveryCodes();
        auth()->user()->forceFill([
            'two_factor_recovery_codes' => $codes,
            'two_factor_confirmed_at' => now(),
        ])->save();

        session()->put('two_factor_verified', true);
        $this->recoveryCodes = $codes;
        $this->message = 'Autentikasi dua faktor (2FA) berhasil diaktifkan. Simpan kode pemulihan di tempat aman.';
    }

    public function disable(): void
    {
        abort_if($this->needsChallenge(), 403);

        auth()->user()->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        session()->forget('two_factor_verified');
        $this->message = '2FA telah dinonaktifkan.';
    }

    /** A password alone must never reveal, replace or switch off an active second factor. */
    private function needsChallenge(): bool
    {
        return auth()->user()->hasTwoFactorEnabled() && ! session()->get('two_factor_verified', false);
    }

    public function render()
    {
        return view('livewire.auth.two-factor-setup-page');
    }
}
