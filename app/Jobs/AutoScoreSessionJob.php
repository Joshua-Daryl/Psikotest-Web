<?php

namespace App\Jobs;

use App\Models\ExamSession;
use App\Services\ScoringService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class AutoScoreSessionJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $examSessionId,
    ) {}

    public function handle(ScoringService $scoringService): void
    {
        $session = ExamSession::find($this->examSessionId);
        if (! $session) {
            return;
        }

        $scoringService->scoreSession($session);
    }
}
