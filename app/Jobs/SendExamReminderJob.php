<?php

namespace App\Jobs;

use App\Repositories\Contracts\ExamSessionRepositoryInterface;
use App\Services\WhatsAppService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendExamReminderJob implements ShouldQueue
{
    use Queueable;

    public function handle(ExamSessionRepositoryInterface $sessions, WhatsAppService $whatsApp): void
    {
        $staleSessions = $sessions->getStaleUnfinishedSessions(24);

        foreach ($staleSessions as $session) {
            $user = $session->participant?->user;
            if (! $user) {
                continue;
            }

            $message = "Pengingat PsikoNusa: Halo {$session->participant->full_name_ktp}, sesi psikotes Anda ({$session->package->name_id}) belum diselesaikan. Silakan login kembali di ".route('login').' untuk melanjutkan tes.';

            $whatsApp->send($user->whatsapp, $message, 'exam_reminder', $user);
        }
    }
}
