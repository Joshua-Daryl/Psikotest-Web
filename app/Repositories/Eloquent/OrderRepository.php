<?php

namespace App\Repositories\Eloquent;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OrderRepository implements OrderRepositoryInterface
{
    public function findById(int $id): ?Order
    {
        return Order::with(['participant.user', 'package', 'partner', 'transactions', 'examSession'])->find($id);
    }

    public function findByCode(string $orderCode): ?Order
    {
        return Order::with(['participant.user', 'package', 'partner', 'examSession'])->where('order_code', $orderCode)->first();
    }

    public function findByGatewayReference(string $reference): ?Order
    {
        return Order::with(['participant.user', 'package'])->where('gateway_reference', $reference)->first();
    }

    public function paginateFiltered(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return Order::with(['participant.user', 'package', 'partner'])
            ->when(! empty($filters['search']), function ($q) use ($filters) {
                $term = '%'.$filters['search'].'%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('order_code', 'like', $term)
                        ->orWhere('invoice_number', 'like', $term)
                        ->orWhereHas('participant', fn ($p) => $p->where('full_name_ktp', 'like', $term));
                });
            })
            ->when(! empty($filters['status']), fn ($q) => $q->where('status', $filters['status']))
            ->when(! empty($filters['gateway']), fn ($q) => $q->where('payment_gateway', $filters['gateway']))
            ->when(! empty($filters['date_from']), fn ($q) => $q->whereDate('created_at', '>=', $filters['date_from']))
            ->when(! empty($filters['date_to']), fn ($q) => $q->whereDate('created_at', '<=', $filters['date_to']))
            ->latest()
            ->paginate($perPage);
    }

    public function forParticipant(int $participantId): LengthAwarePaginator
    {
        return Order::with(['package', 'examSession.result.documents'])
            ->where('participant_id', $participantId)
            ->latest()
            ->paginate(10);
    }

    public function forPartner(int $partnerId, int $perPage = 15): LengthAwarePaginator
    {
        return Order::with(['participant.user', 'package'])
            ->where('partner_id', $partnerId)
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function update(Order $order, array $data): Order
    {
        $order->update($data);

        return $order->fresh();
    }
}
