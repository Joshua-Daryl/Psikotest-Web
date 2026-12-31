<?php

namespace App\Repositories\Eloquent;

use App\Enums\ExamSessionStatus;
use App\Models\ExamSession;
use App\Repositories\Contracts\ExamSessionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ExamSessionRepository implements ExamSessionRepositoryInterface
{
    public function findByUuid(string $uuid): ?ExamSession
    {
        return ExamSession::with(['participant.user', 'package.sections.questions', 'order', 'answers', 'proctoringLogs', 'snapshots', 'result'])
            ->where('session_uuid', $uuid)
            ->first();
    }

    public function findById(int $id): ?ExamSession
    {
        return ExamSession::with(['participant.user', 'package.sections.questions', 'order', 'answers', 'result'])->find($id);
    }

    public function getActiveSessionsForProctoring(): Collection
    {
        return ExamSession::with(['participant.user', 'package', 'proctoringLogs' => fn ($q) => $q->latest('occurred_at')->limit(5), 'snapshots' => fn ($q) => $q->latest('captured_at')->limit(1)])
            ->whereIn('status', [ExamSessionStatus::IN_PROGRESS, ExamSessionStatus::PAUSED, ExamSessionStatus::FLAGGED])
            ->latest('started_at')
            ->get();
    }

    public function getStaleUnfinishedSessions(int $hoursOld = 24): Collection
    {
        return ExamSession::with(['participant.user', 'package'])
            ->whereIn('status', [ExamSessionStatus::SCHEDULED, ExamSessionStatus::IDENTITY_PENDING, ExamSessionStatus::PAUSED])
            ->where('created_at', '<=', now()->subHours($hoursOld))
            ->get();
    }

    public function create(array $data): ExamSession
    {
        return ExamSession::create($data);
    }

    public function update(ExamSession $session, array $data): ExamSession
    {
        $session->update($data);

        return $session->fresh();
    }
}
