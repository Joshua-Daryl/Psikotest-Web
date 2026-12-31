<?php

namespace App\Repositories\Eloquent;

use App\Models\TestResult;
use App\Repositories\Contracts\TestResultRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TestResultRepository implements TestResultRepositoryInterface
{
    public function findById(int $id): ?TestResult
    {
        return TestResult::with([
            'participant.user',
            'participant.partner',
            'session.package.sections',
            'session.proctoringLogs',
            'session.snapshots',
            'psychologist.psychologistProfile',
            'revisions.editor',
            'documents',
        ])->find($id);
    }

    public function findBySessionId(int $sessionId): ?TestResult
    {
        return TestResult::where('exam_session_id', $sessionId)->first();
    }

    public function paginateQueue(array $filters, ?int $psychologistId = null, int $perPage = 15): LengthAwarePaginator
    {
        return TestResult::with(['participant.user', 'session.package', 'psychologist', 'documents' => fn ($q) => $q->latest()->limit(1)])
            ->when($psychologistId !== null, function ($q) use ($psychologistId) {
                $q->where(function ($sub) use ($psychologistId) {
                    $sub->where('psychologist_id', $psychologistId)
                        ->orWhereHas('participant', fn ($p) => $p->where('assigned_psychologist_id', $psychologistId))
                        ->orWhereNull('psychologist_id');
                });
            })
            ->when(! empty($filters['status']), fn ($q) => $q->where('status', $filters['status']))
            ->when(! empty($filters['category']), fn ($q) => $q->whereHas('participant', fn ($p) => $p->where('category', $filters['category'])))
            ->when(! empty($filters['search']), function ($q) use ($filters) {
                $term = '%'.$filters['search'].'%';
                $q->whereHas('participant', fn ($p) => $p->where('full_name_ktp', 'like', $term)->orWhere('destination_country', 'like', $term));
            })
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data): TestResult
    {
        return TestResult::create($data);
    }

    public function update(TestResult $result, array $data): TestResult
    {
        $result->update($data);

        return $result->fresh();
    }
}
