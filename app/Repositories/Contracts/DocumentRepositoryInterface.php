<?php

namespace App\Repositories\Contracts;

use App\Models\Document;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface DocumentRepositoryInterface
{
    public function findById(int $id): ?Document;
    public function findByCodeOrNumber(string $query): ?Document;
    public function paginateForParticipant(int $participantId, int $perPage = 15): LengthAwarePaginator;
    public function paginateForPartner(int $partnerId, int $perPage = 15): LengthAwarePaginator;
    public function create(array $data): Document;
    public function update(Document $document, array $data): Document;
}
