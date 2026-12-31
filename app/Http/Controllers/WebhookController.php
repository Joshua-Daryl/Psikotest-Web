<?php

namespace App\Http\Controllers;

use App\Services\PaymentGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function __construct(
        private readonly PaymentGatewayService $payments,
    ) {}

    public function midtrans(Request $request): JsonResponse
    {
        $handled = $this->payments->handleMidtransWebhook($request->all());

        return response()->json(['ok' => $handled], $handled ? 200 : 400);
    }

    public function xendit(Request $request): JsonResponse
    {
        $token = (string) $request->header('x-callback-token', '');
        $handled = $this->payments->handleXenditWebhook($request->all(), $token);

        return response()->json(['ok' => $handled], $handled ? 200 : 400);
    }
}
