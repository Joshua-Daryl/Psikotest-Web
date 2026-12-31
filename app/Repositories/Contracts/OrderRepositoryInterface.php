<?php

namespace App\Repositories\Contracts;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    public function findById(int $id): ?Order;
    public function findByCode(string $orderCode): ?Order;
    public function findByGatewayReference(string $reference): ?Order;
    public function paginateFiltered(array $filters, int $perPage = 15): LengthAwarePaginator;
    public function forParticipant(int $participantId): LengthAwarePaginator;
    public function forPartner(int $partnerId, int $perPage = 15): LengthAwarePaginator;
    public function create(array $data): Order;
    public function update(Order $order, array $data): Order;
}
