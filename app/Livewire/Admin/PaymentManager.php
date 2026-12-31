<?php

namespace App\Livewire\Admin;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Services\PaymentGatewayService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class PaymentManager extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';
    public ?int $refundOrderId = null;
    public string $refundAmount = '';
    public string $refundReason = '';
    public string $message = '';

    public function markPaid(int $orderId, PaymentGatewayService $payments): void
    {
        $order = Order::with(['participant.user', 'package'])->findOrFail($orderId);
        $payments->markOrderPaid($order, 'manual_reconciliation');
        $this->message = "Order {$order->order_code} berhasil dikonfirmasi Lunas.";
    }

    public function openRefund(int $orderId): void
    {
        $order = Order::findOrFail($orderId);
        $this->refundOrderId = $order->id;
        $this->refundAmount = (string) (int) $order->amount_idr;
        $this->refundReason = '';
    }

    public function processRefund(PaymentGatewayService $payments): void
    {
        $this->validate([
            'refundAmount' => 'required|numeric|min:1',
            'refundReason' => 'required|string|min:5',
        ]);

        $order = Order::findOrFail($this->refundOrderId);
        $payments->processRefund($order, (float) $this->refundAmount, $this->refundReason);
        $this->refundOrderId = null;
        $this->message = "Refund untuk {$order->order_code} berhasil dicatat.";
    }

    public function render(OrderRepositoryInterface $orders)
    {
        return view('livewire.admin.payment-manager', [
            'orders' => $orders->paginateFiltered([
                'search' => $this->search,
                'status' => $this->status,
            ], 15),
            'statuses' => OrderStatus::cases(),
        ]);
    }
}
