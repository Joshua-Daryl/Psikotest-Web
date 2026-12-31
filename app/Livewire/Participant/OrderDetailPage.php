<?php

namespace App\Livewire\Participant;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Services\PaymentGatewayService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class OrderDetailPage extends Component
{
    public Order $order;
    public string $message = '';

    public function mount(string $orderCode, OrderRepositoryInterface $orders): void
    {
        $order = $orders->findByCode($orderCode);
        abort_unless($order && $order->participant->user_id === auth()->id(), 403);
        $this->order = $order;
    }

    public function simulateSandboxPayment(PaymentGatewayService $payments): void
    {
        abort_unless(PaymentGatewayService::sandboxAllowed(), 403);

        if ($this->order->status === OrderStatus::PENDING) {
            $this->order = $payments->markOrderPaid($this->order, 'qris_sandbox')->load(['participant.user', 'package', 'examSession']);
            $this->message = 'Pembayaran berhasil dikonfirmasi! Sesi psikotes Anda sudah siap dimulai.';
        }
    }

    public function render()
    {
        return view('livewire.participant.order-detail-page');
    }
}
