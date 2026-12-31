<?php

namespace App\Repositories\Contracts;

use App\Models\Participant;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ParticipantRepositoryInterface
{
    public function findById(int $id): ?Participant;
    public function findByUserId(int $userId): ?Participant;
    public function findByNikHash(string $nikHash): ?Participant;
    public function paginateFiltered(array $filters, int $perPage = 15): LengthAwarePaginator;
    public function forExport(array $filters): Collection;
    public function forPartner(int $partnerId, array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function create(array $data): Participant;
    public function update(Participant $participant, array $data): Participant;
}
