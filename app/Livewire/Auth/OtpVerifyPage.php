<?php

namespace App\Livewire\Auth;

use App\Services\OtpService;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class OtpVerifyPage extends Component
{
    public string $code = '';
    public string $channel = 'whatsapp';
    public string $statusMessage = '';

    public function mount(): void
    {
        if (auth()->user()?->isVerified()) {
            $this->redirectRoute(auth()->user()->role->dashboardRoute());
        }
    }

    public function verify(OtpService $otpService)
    {
        $this->validate([
            'code' => 'required|digits:6',
        ]);

        $user = auth()->user();
        if (! RateLimiter::attempt('otp-verify|'.$user->id, 10, fn () => true, 600)) {
            $this->addError('code', 'Terlalu banyak percobaan. Coba lagi dalam beberapa menit.');

            return;
        }

        if (! $otpService->verify($user, $this->code, 'registration')) {
            $this->addError('code', 'Kode OTP salah atau sudah kedaluwarsa.');

            return;
        }

        return redirect()->route($user->role->dashboardRoute())
            ->with('success', 'Akun Anda berhasil diverifikasi!');
    }

    public function resend(OtpService $otpService): void
    {
        $cooldown = (int) config('psikonusa.otp.resend_cooldown_seconds', 60);
        if (! RateLimiter::attempt('otp-send|'.auth()->id(), 1, fn () => true, $cooldown)) {
            $this->statusMessage = "Tunggu {$cooldown} detik sebelum meminta kode baru.";

            return;
        }

        $otpService->generateAndSend(auth()->user(), $this->channel === 'email' ? 'email' : 'whatsapp', 'registration');
        $this->statusMessage = 'Kode OTP baru telah dikirim melalui '.($this->channel === 'email' ? 'Email' : 'WhatsApp').'.';
    }

    public function render()
    {
        return view('livewire.auth.otp-verify-page');
    }
}
