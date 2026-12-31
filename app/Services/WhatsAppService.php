<?php

namespace App\Services;

use App\Models\NotificationLog;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function normalizeNumber(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number) ?? '';

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    public function send(string $recipient, string $message, string $eventType = 'general', ?User $user = null): bool
    {
        $target = $this->normalizeNumber($recipient);
        $driver = config('services.whatsapp.driver', 'log');

        $log = NotificationLog::create([
            'user_id' => $user?->id,
            'channel' => 'whatsapp',
            'event_type' => $eventType,
            'recipient' => $target,
            'message_preview' => $eventType === 'otp_verification' ? '[kode OTP disembunyikan]' : mb_substr($message, 0, 220),
            'status' => 'queued',
        ]);

        try {
            $sent = match ($driver) {
                'fonnte' => $this->sendViaFonnte($target, $message),
                'cloud_api' => $this->sendViaCloudApi($target, $message),
                default => $this->sendViaLog($target, $message, $eventType),
            };

            $log->update([
                'status' => $sent ? 'sent' : 'failed',
                'sent_at' => $sent ? now() : null,
            ]);

            return $sent;
        } catch (\Throwable $e) {
            Log::warning('WhatsApp send failed', [
                'driver' => $driver,
                'target' => $target,
                'event' => $eventType,
                'error' => $e->getMessage(),
            ]);

            $log->update([
                'status' => 'failed',
                'error_message' => mb_substr($e->getMessage(), 0, 500),
            ]);

            return false;
        }
    }

    private function sendViaFonnte(string $target, string $message): bool
    {
        $token = config('services.whatsapp.fonnte.token');
        $baseUrl = rtrim((string) config('services.whatsapp.fonnte.base_url', 'https://api.fonnte.com'), '/');

        if (empty($token)) {
            return $this->sendViaLog($target, $message, 'fonnte_no_token');
        }

        $response = Http::timeout(10)
            ->withHeaders(['Authorization' => $token])
            ->asForm()
            ->post("{$baseUrl}/send", [
                'target' => $target,
                'message' => $message,
                'countryCode' => '62',
            ]);

        // Fonnte answers 200 with status=false when it rejects a message.
        return $response->successful() && $response->json('status') !== false;
    }

    private function sendViaCloudApi(string $target, string $message): bool
    {
        $token = config('services.whatsapp.cloud_api.token');
        $phoneNumberId = config('services.whatsapp.cloud_api.phone_number_id');
        $version = config('services.whatsapp.cloud_api.version', 'v21.0');

        if (empty($token) || empty($phoneNumberId)) {
            return $this->sendViaLog($target, $message, 'cloud_api_no_token');
        }

        $response = Http::timeout(10)
            ->withToken($token)
            ->post("https://graph.facebook.com/{$version}/{$phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $target,
                'type' => 'text',
                'text' => ['body' => $message],
            ]);

        return $response->successful();
    }

    private function sendViaLog(string $target, string $message, string $eventType): bool
    {
        // Production logs must never hold OTP codes or participant messages.
        if (app()->isProduction()) {
            Log::warning("[WhatsApp:{$eventType}] not sent: no WhatsApp gateway is configured.");

            return false;
        }

        Log::info("[WhatsApp:{$eventType}] to={$target} message={$message}");

        return true;
    }
}
