<?php

namespace App\Repositories\Contracts;

use App\Models\TestResult;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TestResultRepositoryInterface
{
    public function findById(int $id): ?TestResult;
    public function findBySessionId(int $sessionId): ?TestResult;
    public function paginateQueue(array $filters, ?int $psychologistId = null, int $perPage = 15): LengthAwarePaginator;
    public function create(array $data): TestResult;
    public function update(TestResult $result, array $data): TestResult;
}
