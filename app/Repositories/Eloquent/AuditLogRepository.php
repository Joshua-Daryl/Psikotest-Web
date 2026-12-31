<?php

namespace App\Repositories\Eloquent;

use App\Models\AuditLog;
use App\Repositories\Contracts\AuditLogRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AuditLogRepository implements AuditLogRepositoryInterface
{
    public function record(array $data): AuditLog
    {
        return AuditLog::create([
            'user_id' => $data['user_id'] ?? auth()->id(),
            'action' => $data['action'],
            'subject_type' => $data['subject_type'] ?? null,
            'subject_id' => $data['subject_id'] ?? null,
            'description' => $data['description'] ?? null,
            'metadata' => $data['metadata'] ?? null,
            'ip_address' => $data['ip_address'] ?? request()?->ip(),
            'user_agent' => $data['user_agent'] ?? substr((string) request()?->userAgent(), 0, 255),
            'created_at' => now(),
        ]);
    }

    public function paginateLatest(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        return AuditLog::with('user')
            ->when(! empty($filters['action']), fn ($q) => $q->where('action', $filters['action']))
            ->when(! empty($filters['search']), fn ($q) => $q->where('description', 'like', '%'.$filters['search'].'%'))
            ->latest('created_at')
            ->paginate($perPage);
    }
}
