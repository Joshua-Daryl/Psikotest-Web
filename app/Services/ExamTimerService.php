<?php

namespace App\Services;

use App\Models\ExamSession;
use Illuminate\Support\Facades\Cache;

/**
 * Redis-backed exam & section timer with DB fallback for resilience (NFR-04, NFR-05).
 */
class ExamTimerService
{
    public function startSessionTimer(ExamSession $session): void
    {
        $totalMinutes = (int) $session->package->duration_minutes;
        $expiresAt = $session->expires_at ?: now()->addMinutes($totalMinutes);

        Cache::put(
            $this->sessionKey($session->session_uuid),
            $expiresAt->toIso8601String(),
            now()->addHours(6)
        );
    }

    public function startSectionTimer(ExamSession $session, int $sectionId, int $durationMinutes): int
    {
        $key = $this->sectionKey($session->session_uuid, $sectionId);
        $cached = Cache::get($key);

        if ($cached) {
            $deadline = \Illuminate\Support\Carbon::parse($cached);

            return max(0, (int) now()->diffInSeconds($deadline, false));
        }

        $deadline = now()->addMinutes($durationMinutes);
        if ($session->expires_at && $deadline->greaterThan($session->expires_at)) {
            $deadline = $session->expires_at->copy();
        }

        Cache::put($key, $deadline->toIso8601String(), now()->addHours(6));

        return max(0, (int) now()->diffInSeconds($deadline, false));
    }

    public function getSessionRemainingSeconds(ExamSession $session): int
    {
        $cached = Cache::get($this->sessionKey($session->session_uuid));
        if ($cached) {
            $deadline = \Illuminate\Support\Carbon::parse($cached);

            return max(0, (int) now()->diffInSeconds($deadline, false));
        }

        return $session->remaining_seconds;
    }

    public function getSectionRemainingSeconds(ExamSession $session, int $sectionId, int $fallbackMinutes): int
    {
        $cached = Cache::get($this->sectionKey($session->session_uuid, $sectionId));
        if (! $cached) {
            return $this->startSectionTimer($session, $sectionId, $fallbackMinutes);
        }

        $deadline = \Illuminate\Support\Carbon::parse($cached);

        return max(0, (int) now()->diffInSeconds($deadline, false));
    }

    public function cacheAnswer(string $sessionUuid, int $questionId, string $value): void
    {
        $key = "exam:{$sessionUuid}:answers";
        $answers = Cache::get($key, []);
        $answers[$questionId] = [
            'value' => $value,
            'at' => now()->toIso8601String(),
        ];

        Cache::put($key, $answers, now()->addHours(6));
    }

    public function clearSession(string $sessionUuid): void
    {
        Cache::forget($this->sessionKey($sessionUuid));
        Cache::forget("exam:{$sessionUuid}:answers");
    }

    private function sessionKey(string $uuid): string
    {
        return "exam:{$uuid}:deadline";
    }

    private function sectionKey(string $uuid, int $sectionId): string
    {
        return "exam:{$uuid}:section:{$sectionId}:deadline";
    }
}
