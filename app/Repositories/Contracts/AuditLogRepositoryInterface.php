<?php

namespace App\Repositories\Contracts;

use App\Models\AuditLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface AuditLogRepositoryInterface
{
    public function record(array $data): AuditLog;
    public function paginateLatest(array $filters = [], int $perPage = 25): LengthAwarePaginator;
}
