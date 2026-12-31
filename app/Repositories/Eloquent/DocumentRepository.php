<?php

namespace App\Repositories\Eloquent;

use App\Models\Document;
use App\Repositories\Contracts\DocumentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DocumentRepository implements DocumentRepositoryInterface
{
    public function findById(int $id): ?Document
    {
        return Document::with(['participant.user', 'result.session.package', 'signer.psychologistProfile', 'revoker'])->find($id);
    }

    public function findByCodeOrNumber(string $query): ?Document
    {
        $normalized = strtoupper(trim($query));

        return Document::with(['participant', 'result.session.package', 'signer.psychologistProfile'])
            ->where(function ($q) use ($query, $normalized) {
                $q->where('verification_code', $normalized)
                    ->orWhere('document_number', $query)
                    ->orWhere('document_number', $normalized);
            })
            ->first();
    }

    public function paginateForParticipant(int $participantId, int $perPage = 15): LengthAwarePaginator
    {
        return Document::with(['result.session.package', 'signer.psychologistProfile'])
            ->where('participant_id', $participantId)
            ->latest('issued_at')
            ->paginate($perPage);
    }

    public function paginateForPartner(int $partnerId, int $perPage = 15): LengthAwarePaginator
    {
        return Document::with(['participant', 'result.session.package', 'signer.psychologistProfile'])
            ->whereHas('participant', fn ($q) => $q->where('partner_id', $partnerId))
            ->latest('issued_at')
            ->paginate($perPage);
    }

    public function create(array $data): Document
    {
        return Document::create($data);
    }

    public function update(Document $document, array $data): Document
    {
        $document->update($data);

        return $document->fresh();
    }
}
