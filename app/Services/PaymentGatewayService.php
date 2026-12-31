<?php

namespace App\Services;

use App\Enums\ExamSessionStatus;
use App\Enums\OrderStatus;
use App\Models\ExamSession;
use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentGatewayService
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly AuditService $audit,
        private readonly WhatsAppService $whatsApp,
    ) {}

    /** Simulated payments hand out exams for free, so they exist only on a developer machine. */
    public static function sandboxAllowed(): bool
    {
        return app()->environment('local', 'testing');
    }

    /**
     * Gateways a participant may pick. PayPal is left out of production: nothing captures
     * or confirms a PayPal order yet, so such a payment would never complete.
     */
    public static function availableGateways(): array
    {
        if (self::sandboxAllowed()) {
            return ['midtrans', 'xendit', 'paypal'];
        }

        return array_keys(array_filter([
            'midtrans' => filled(config('services.payment.midtrans.server_key')),
            'xendit' => filled(config('services.payment.xendit.secret_key'))
                && filled(config('services.payment.xendit.webhook_token')),
        ]));
    }

    public function createPaymentCharge(Order $order, string $preferredGateway = ''): array
    {
        $gateway = $preferredGateway ?: config('services.payment.gateway', 'midtrans');
        if (! in_array($gateway, self::availableGateways(), true)) {
            throw new \RuntimeException('Metode pembayaran ini belum tersedia.');
        }

        return match ($gateway) {
            'midtrans' => $this->chargeMidtrans($order),
            'xendit' => $this->chargeXendit($order),
            'paypal' => $this->chargePayPal($order),
            default => $this->chargeSandbox($order),
        };
    }

    private function chargeMidtrans(Order $order): array
    {
        $serverKey = config('services.payment.midtrans.server_key');
        if (empty($serverKey)) {
            return $this->chargeSandbox($order);
        }

        $isProd = (bool) config('services.payment.midtrans.is_production', false);
        $baseUrl = $isProd
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $user = $order->participant->user;

        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_code,
                'gross_amount' => (int) round((float) $order->amount_idr),
            ],
            'item_details' => [
                [
                    'id' => $order->package->code,
                    'price' => (int) round((float) $order->amount_idr),
                    'quantity' => 1,
                    'name' => Str::limit($order->package->name_id, 45, ''),
                ],
            ],
            'customer_details' => [
                'first_name' => $order->participant->full_name_ktp,
                'email' => $user->email,
                'phone' => $user->whatsapp,
            ],
            'enabled_payments' => ['qris', 'gopay', 'shopeepay', 'bca_va', 'bni_va', 'bri_va', 'permata_va', 'credit_card'],
            'callbacks' => [
                'finish' => route('participant.orders.show', $order->order_code),
            ],
        ];

        $response = Http::timeout(15)
            ->withBasicAuth($serverKey, '')
            ->post($baseUrl, $payload);

        if (! $response->successful()) {
            Log::error('Midtrans charge error', ['order' => $order->order_code, 'body' => $response->body()]);
            throw new \RuntimeException('Gagal membuat transaksi Midtrans. Silakan coba kembali.');
        }

        $data = $response->json();

        $this->orders->update($order, [
            'payment_gateway' => 'midtrans',
            'gateway_reference' => $order->order_code,
            'payment_url' => $data['redirect_url'] ?? null,
            'expires_at' => now()->addHours(24),
            'metadata' => array_merge($order->metadata ?? [], ['snap_token' => $data['token'] ?? null]),
        ]);

        return [
            'gateway' => 'midtrans',
            'snap_token' => $data['token'] ?? null,
            'payment_url' => $data['redirect_url'] ?? null,
        ];
    }

    private function chargeXendit(Order $order): array
    {
        $secretKey = config('services.payment.xendit.secret_key');
        if (empty($secretKey)) {
            return $this->chargeSandbox($order);
        }

        $user = $order->participant->user;
        $response = Http::timeout(15)
            ->withBasicAuth($secretKey, '')
            ->post('https://api.xendit.co/v2/invoices', [
                'external_id' => $order->order_code,
                'amount' => (float) $order->amount_idr,
                'payer_email' => $user->email,
                'description' => "PsikoNusa - {$order->package->name_id} ({$order->order_code})",
                'currency' => 'IDR',
                'invoice_duration' => 86400,
                'success_redirect_url' => route('participant.orders.show', $order->order_code),
                'failure_redirect_url' => route('participant.orders.show', $order->order_code),
            ]);

        if (! $response->successful()) {
            Log::error('Xendit charge error', ['order' => $order->order_code, 'body' => $response->body()]);
            throw new \RuntimeException('Gagal membuat invoice Xendit.');
        }

        $data = $response->json();

        $this->orders->update($order, [
            'payment_gateway' => 'xendit',
            'gateway_reference' => $data['id'] ?? $order->order_code,
            'payment_url' => $data['invoice_url'] ?? null,
            'expires_at' => now()->addHours(24),
        ]);

        return [
            'gateway' => 'xendit',
            'payment_url' => $data['invoice_url'] ?? null,
        ];
    }

    private function chargePayPal(Order $order): array
    {
        $clientId = config('services.payment.paypal.client_id');
        $clientSecret = config('services.payment.paypal.client_secret');

        if (empty($clientId) || empty($clientSecret)) {
            return $this->chargeSandbox($order, 'paypal');
        }

        $baseUrl = config('services.payment.paypal.mode') === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';

        $tokenResponse = Http::asForm()
            ->withBasicAuth($clientId, $clientSecret)
            ->post("{$baseUrl}/v1/oauth2/token", ['grant_type' => 'client_credentials']);

        if (! $tokenResponse->successful()) {
            throw new \RuntimeException('Gagal autentikasi PayPal.');
        }

        $accessToken = $tokenResponse->json('access_token');
        $currency = $order->currency === 'IDR' ? 'USD' : $order->currency;
        $amount = $order->currency === 'IDR'
            ? round((float) $order->amount_idr / (float) config('psikonusa.currencies.USD.rate', 16200), 2)
            : (float) $order->amount_charged;

        $createResponse = Http::withToken($accessToken)
            ->post("{$baseUrl}/v2/checkout/orders", [
                'intent' => 'CAPTURE',
                'purchase_units' => [
                    [
                        'reference_id' => $order->order_code,
                        'amount' => [
                            'currency_code' => $currency,
                            'value' => number_format($amount, 2, '.', ''),
                        ],
                        'description' => "PsikoNusa Assessment - {$order->order_code}",
                    ],
                ],
                'application_context' => [
                    'return_url' => route('participant.orders.show', $order->order_code),
                    'cancel_url' => route('participant.orders.show', $order->order_code),
                ],
            ]);

        if (! $createResponse->successful()) {
            throw new \RuntimeException('Gagal membuat order PayPal.');
        }

        $data = $createResponse->json();
        $approveUrl = collect($data['links'] ?? [])->firstWhere('rel', 'approve')['href'] ?? null;

        $this->orders->update($order, [
            'payment_gateway' => 'paypal',
            'gateway_reference' => $data['id'] ?? $order->order_code,
            'payment_url' => $approveUrl,
            'expires_at' => now()->addHours(24),
        ]);

        return [
            'gateway' => 'paypal',
            'payment_url' => $approveUrl,
        ];
    }

    private function chargeSandbox(Order $order, string $label = 'sandbox'): array
    {
        if (! self::sandboxAllowed()) {
            throw new \RuntimeException('Metode pembayaran ini belum tersedia.');
        }

        $url = route('participant.orders.show', $order->order_code);

        $this->orders->update($order, [
            'payment_gateway' => $label,
            'gateway_reference' => 'SBX-'.$order->order_code,
            'payment_url' => $url,
            'expires_at' => now()->addHours(24),
        ]);

        return [
            'gateway' => $label,
            'payment_url' => $url,
        ];
    }

    public function handleMidtransWebhook(array $payload): bool
    {
        $orderCode = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $serverKey = (string) config('services.payment.midtrans.server_key', '');

        $expectedSignature = hash('sha512', $orderCode.$statusCode.$grossAmount.$serverKey);
        $isValid = ! empty($serverKey) && hash_equals($expectedSignature, $signatureKey);

        $order = $this->orders->findByCode($orderCode);
        if (! $order) {
            return false;
        }

        $txStatus = (string) ($payload['transaction_status'] ?? '');

        PaymentTransaction::create([
            'order_id' => $order->id,
            'gateway' => 'midtrans',
            'event_type' => $txStatus,
            'external_transaction_id' => $payload['transaction_id'] ?? null,
            'status' => $txStatus,
            'gross_amount' => (float) $grossAmount,
            'payload' => $payload,
            'signature_valid' => $isValid,
        ]);

        if (! $isValid) {
            Log::warning('Invalid Midtrans webhook signature', ['order' => $orderCode]);

            return false;
        }

        if (in_array($txStatus, ['capture', 'settlement'], true)) {
            if ((int) round((float) $grossAmount) !== (int) round((float) $order->amount_idr)) {
                Log::warning('Midtrans amount mismatch', ['order' => $orderCode]);

                return false;
            }

            $fraud = (string) ($payload['fraud_status'] ?? 'accept');
            if ($fraud === 'accept') {
                $this->markOrderPaid($order, (string) ($payload['payment_type'] ?? 'midtrans'));
            }
        } elseif ($txStatus === 'expire') {
            $this->orders->update($order, ['status' => OrderStatus::EXPIRED]);
        } elseif (in_array($txStatus, ['cancel', 'deny'], true)) {
            $this->orders->update($order, ['status' => OrderStatus::FAILED]);
        }

        return true;
    }

    public function handleXenditWebhook(array $payload, string $callbackToken): bool
    {
        $configured = (string) config('services.payment.xendit.webhook_token', '');
        $isValid = ! empty($configured) && hash_equals($configured, $callbackToken);

        $orderCode = (string) ($payload['external_id'] ?? '');
        $order = $this->orders->findByCode($orderCode);
        if (! $order) {
            return false;
        }

        $status = strtoupper((string) ($payload['status'] ?? ''));

        PaymentTransaction::create([
            'order_id' => $order->id,
            'gateway' => 'xendit',
            'event_type' => 'invoice.'.$status,
            'external_transaction_id' => $payload['id'] ?? null,
            'status' => $status,
            'gross_amount' => (float) ($payload['paid_amount'] ?? $payload['amount'] ?? 0),
            'payload' => $payload,
            'signature_valid' => $isValid,
        ]);

        if (! $isValid) {
            return false;
        }

        if ($status === 'PAID' || $status === 'SETTLED') {
            if ((float) ($payload['paid_amount'] ?? $payload['amount'] ?? 0) < (float) $order->amount_idr) {
                Log::warning('Xendit amount mismatch', ['order' => $orderCode]);

                return false;
            }

            $this->markOrderPaid($order, strtolower((string) ($payload['payment_channel'] ?? 'xendit')));
        } elseif ($status === 'EXPIRED') {
            $this->orders->update($order, ['status' => OrderStatus::EXPIRED]);
        }

        return true;
    }

    public function markOrderPaid(Order $order, string $paymentMethod = 'manual'): Order
    {
        return DB::transaction(function () use ($order, $paymentMethod) {
            // A replayed gateway notification must not revive a refunded order.
            if (in_array($order->status, [OrderStatus::PAID, OrderStatus::REFUNDED], true)) {
                return $order;
            }

            $invoiceNumber = $order->invoice_number ?: 'INV-'.now()->format('Ym').'-'.str_pad((string) $order->id, 5, '0', STR_PAD_LEFT);

            $updated = $this->orders->update($order, [
                'status' => OrderStatus::PAID,
                'payment_method' => $paymentMethod,
                'paid_at' => now(),
                'invoice_number' => $invoiceNumber,
            ]);

            $this->ensureExamSessionExists($updated);

            $this->audit->log(
                'order.paid',
                $updated,
                "Pembayaran order {$updated->order_code} berhasil dikonfirmasi ({$paymentMethod})."
            );

            $user = $updated->participant->user;
            $this->whatsApp->send(
                $user->whatsapp,
                "Pembayaran PsikoNusa LUNAS!\nKode Pesanan: {$updated->order_code}\nInvoice: {$invoiceNumber}\nPaket: {$updated->package->name_id}\nSilakan login untuk verifikasi identitas & memulai tes.",
                'payment_paid',
                $user
            );

            return $updated;
        });
    }

    public function ensureExamSessionExists(Order $order): ExamSession
    {
        if ($order->examSession) {
            return $order->examSession;
        }

        $sections = $order->package->sections()->with('questions')->get();
        $questionOrderMap = [];
        foreach ($sections as $section) {
            $ids = $section->questions->pluck('id')->all();
            if ($section->randomize_questions) {
                shuffle($ids);
            }
            $questionOrderMap[$section->id] = $ids;
        }

        return ExamSession::create([
            'session_uuid' => (string) Str::uuid(),
            'order_id' => $order->id,
            'participant_id' => $order->participant_id,
            'test_package_id' => $order->test_package_id,
            'status' => ExamSessionStatus::SCHEDULED,
            'language' => $order->package->is_bilingual ? ($order->participant->user->locale ?: 'id') : 'id',
            'scheduled_at' => $order->scheduled_at,
            'question_order_map' => $questionOrderMap,
            'section_timestamps' => [],
        ]);
    }

    public function processRefund(Order $order, float $amount, string $reason): Order
    {
        $updated = $this->orders->update($order, [
            'status' => OrderStatus::REFUNDED,
            'refund_amount' => min($amount, (float) $order->amount_idr),
            'refund_reason' => $reason,
            'refunded_at' => now(),
        ]);

        $this->audit->log(
            'order.refunded',
            $updated,
            "Refund diproses untuk {$updated->order_code}: Rp ".number_format($amount, 0, ',', '.')." - {$reason}"
        );

        return $updated;
    }
}
