<?php

namespace App\Livewire\Participant;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\TestPackage;
use App\Services\PaymentGatewayService;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class CheckoutPage extends Component
{
    public TestPackage $package;
    public string $currency = 'IDR';
    public string $gateway = '';
    public bool $start_immediately = true;
    public string $scheduled_at = '';
    public bool $terms_accepted = false;

    public function mount(TestPackage $package): void
    {
        $this->package = $package;
        $default = config('services.payment.gateway', 'midtrans');
        $available = PaymentGatewayService::availableGateways();
        $this->gateway = in_array($default, $available, true) ? $default : ($available[0] ?? '');
    }

    public function placeOrder(PaymentGatewayService $payments)
    {
        $this->validate([
            'gateway' => ['required', Rule::in(PaymentGatewayService::availableGateways())],
            'currency' => ['required', Rule::in(array_keys(config('psikonusa.currencies')))],
            'terms_accepted' => 'accepted',
            'scheduled_at' => $this->start_immediately ? 'nullable' : 'required|date|after:now',
        ], [
            'gateway.required' => 'Pembayaran online belum tersedia. Silakan hubungi admin.',
            'gateway.in' => 'Pembayaran online belum tersedia. Silakan hubungi admin.',
            'terms_accepted.accepted' => 'Anda wajib menyetujui Syarat & Ketentuan pemeriksaan sebelum melanjutkan pembayaran.',
        ]);

        $participant = auth()->user()->participant;
        $price = $this->package->priceInCurrency($this->currency);

        $order = Order::create([
            'order_code' => 'ORD-'.now()->format('ymd').'-'.strtoupper(Str::random(6)),
            'participant_id' => $participant->id,
            'test_package_id' => $this->package->id,
            'partner_id' => $participant->partner_id,
            'currency' => $price['currency'],
            'exchange_rate' => $price['rate'],
            'amount_idr' => $this->package->price_idr,
            'amount_charged' => $price['amount'],
            'status' => OrderStatus::PENDING,
            'terms_accepted' => true,
            'terms_accepted_at' => now(),
            'start_immediately' => $this->start_immediately,
            'scheduled_at' => $this->start_immediately ? null : $this->scheduled_at,
            'expires_at' => now()->addHours(24),
        ]);

        $preferredGateway = $this->currency !== 'IDR' && $this->gateway === 'midtrans'
            && in_array('paypal', PaymentGatewayService::availableGateways(), true) ? 'paypal' : $this->gateway;

        try {
            $payments->createPaymentCharge($order->load(['participant.user', 'package']), $preferredGateway);
        } catch (\RuntimeException $e) {
            report($e);
            $order->delete();
            $this->addError('gateway', $e->getMessage());

            return;
        }

        return redirect()->route('participant.orders.show', $order->order_code);
    }

    public function render()
    {
        return view('livewire.participant.checkout-page', [
            'currencies' => config('psikonusa.currencies'),
            'gateways' => PaymentGatewayService::availableGateways(),
            'price' => $this->package->priceInCurrency($this->currency),
        ]);
    }
}
