<?php

namespace App\Repositories\Eloquent;

use App\Models\Participant;
use App\Repositories\Contracts\ParticipantRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ParticipantRepository implements ParticipantRepositoryInterface
{
    public function findById(int $id): ?Participant
    {
        return Participant::with(['user', 'partner', 'assignedPsychologist.psychologistProfile', 'orders.package', 'examSessions', 'documents'])->find($id);
    }

    public function findByUserId(int $userId): ?Participant
    {
        return Participant::with(['user', 'partner', 'assignedPsychologist.psychologistProfile'])->where('user_id', $userId)->first();
    }

    public function findByNikHash(string $nikHash): ?Participant
    {
        return Participant::where('nik_hash', $nikHash)->first();
    }

    public function paginateFiltered(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->buildQuery($filters)
            ->with(['user', 'partner', 'assignedPsychologist', 'orders' => fn ($q) => $q->latest()->limit(1), 'examSessions' => fn ($q) => $q->latest()->limit(1), 'documents' => fn ($q) => $q->latest()->limit(1)])
            ->latest()
            ->paginate($perPage);
    }

    public function forExport(array $filters): Collection
    {
        return $this->buildQuery($filters)
            ->with(['user', 'partner', 'assignedPsychologist', 'orders', 'examSessions', 'results', 'documents'])
            ->latest()
            ->get();
    }

    public function forPartner(int $partnerId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $filters['partner_id'] = $partnerId;

        return $this->paginateFiltered($filters, $perPage);
    }

    public function create(array $data): Participant
    {
        return Participant::create($data);
    }

    public function update(Participant $participant, array $data): Participant
    {
        $participant->update($data);

        return $participant->fresh();
    }

    private function buildQuery(array $filters): Builder
    {
        return Participant::query()
            ->when(! empty($filters['search']), function (Builder $q) use ($filters) {
                $term = '%'.$filters['search'].'%';
                $q->where(function (Builder $sub) use ($term) {
                    $sub->where('full_name_ktp', 'like', $term)
                        ->orWhere('destination_country', 'like', $term)
                        ->orWhereHas('user', fn (Builder $u) => $u->where('email', 'like', $term)->orWhere('whatsapp', 'like', $term));
                });
            })
            ->when(! empty($filters['category']), fn (Builder $q) => $q->where('category', $filters['category']))
            ->when(! empty($filters['destination_country']), fn (Builder $q) => $q->where('destination_country', $filters['destination_country']))
            ->when(! empty($filters['partner_id']), fn (Builder $q) => $q->where('partner_id', (int) $filters['partner_id']))
            ->when(! empty($filters['date_from']), fn (Builder $q) => $q->whereDate('created_at', '>=', $filters['date_from']))
            ->when(! empty($filters['date_to']), fn (Builder $q) => $q->whereDate('created_at', '<=', $filters['date_to']));
    }
}
