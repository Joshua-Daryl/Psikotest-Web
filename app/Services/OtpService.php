<?php

namespace App\Services;

use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    public function __construct(
        private readonly WhatsAppService $whatsApp,
    ) {}

    public function generateAndSend(User $user, string $channel = 'whatsapp', string $purpose = 'registration'): OtpCode
    {
        $code = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $ttl = (int) config('psikonusa.otp.ttl_minutes', 10);
        $identifier = $channel === 'email' ? $user->email : $user->whatsapp;

        OtpCode::where('identifier', $identifier)
            ->where('purpose', $purpose)
            ->whereNull('verified_at')
            ->delete();

        $otp = OtpCode::create([
            'user_id' => $user->id,
            'identifier' => $identifier,
            'channel' => $channel,
            'purpose' => $purpose,
            'code_hash' => Hash::make($code),
            'attempts' => 0,
            'expires_at' => now()->addMinutes($ttl),
        ]);

        $message = "Kode OTP PsikoNusa Anda: {$code}. Berlaku {$ttl} menit. Jangan bagikan kode ini kepada siapa pun.";

        if ($channel === 'whatsapp') {
            $this->whatsApp->send($user->whatsapp, $message, 'otp_verification', $user);
        } else {
            try {
                Mail::raw($message, function ($mail) use ($user) {
                    $mail->to($user->email)->subject('Kode Verifikasi OTP PsikoNusa');
                });
            } catch (\Throwable $e) {
                report($e);
            }
        }

        if (app()->environment('local', 'testing')) {
            session()->flash('debug_otp_code', $code);
        }

        return $otp;
    }

    public function verify(User $user, string $code, string $purpose = 'registration'): bool
    {
        $maxAttempts = (int) config('psikonusa.otp.max_attempts', 5);

        $otp = OtpCode::where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->whereNull('verified_at')
            ->latest()
            ->first();

        if (! $otp || $otp->isExpired() || $otp->attempts >= $maxAttempts) {
            return false;
        }

        $otp->increment('attempts');

        if (! Hash::check(trim($code), $otp->code_hash)) {
            return false;
        }

        $otp->update(['verified_at' => now()]);

        if ($otp->channel === 'whatsapp') {
            $user->forceFill(['whatsapp_verified_at' => now()])->save();
        } else {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        return true;
    }
}
