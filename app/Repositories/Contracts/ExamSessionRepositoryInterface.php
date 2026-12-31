<?php

namespace App\Repositories\Contracts;

use App\Models\ExamSession;
use Illuminate\Database\Eloquent\Collection;

interface ExamSessionRepositoryInterface
{
    public function findByUuid(string $uuid): ?ExamSession;
    public function findById(int $id): ?ExamSession;
    public function getActiveSessionsForProctoring(): Collection;
    public function getStaleUnfinishedSessions(int $hoursOld = 24): Collection;
    public function create(array $data): ExamSession;
    public function update(ExamSession $session, array $data): ExamSession;
}
