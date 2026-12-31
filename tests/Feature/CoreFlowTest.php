<?php

namespace Tests\Feature;

use App\Enums\ResultStatus;
use App\Models\Document;
use App\Models\Order;
use App\Models\TestPackage;
use App\Models\User;
use App\Services\DocumentService;
use App\Services\PaymentGatewayService;
use App\Services\ScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoreFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load(): void
    {
        $this->seed();

        $this->get('/')->assertOk();
        $this->get('/paket')->assertOk();
        $this->get('/verifikasi')->assertOk();
        $this->get('/bantuan')->assertOk();
        $this->get('/daftar')->assertOk();
        $this->get('/masuk')->assertOk();
    }

    public function test_end_to_end_scoring_document_and_verification(): void
    {
        $this->seed();

        $user = User::where('email', 'peserta.cpmi@example.com')->firstOrFail();
        $psychologist = User::where('email', 'psikolog1@psikonusa.id')->firstOrFail();
        $package = TestPackage::where('code', 'CPMI-STD')->firstOrFail();

        $order = Order::create([
            'order_code' => 'ORD-TEST-0001',
            'participant_id' => $user->participant->id,
            'test_package_id' => $package->id,
            'currency' => 'IDR',
            'exchange_rate' => 1,
            'amount_idr' => $package->price_idr,
            'amount_charged' => $package->price_idr,
            'status' => 'pending',
            'terms_accepted' => true,
            'terms_accepted_at' => now(),
        ]);

        $payments = app(PaymentGatewayService::class);
        $payments->markOrderPaid($order, 'qris_test');

        $session = $order->fresh()->examSession;
        $this->assertNotNull($session);

        $result = app(ScoringService::class)->scoreSession($session);
        $this->assertEquals(ResultStatus::PENDING_REVIEW, $result->status);

        $approved = app(ScoringService::class)->savePsychologistReview(
            $result,
            $psychologist,
            [
                'final_recommendation' => 'recommended',
                'interpretation_id' => 'Peserta menunjukkan stabilitas emosi dan adaptabilitas yang baik untuk bekerja di luar negeri.',
            ],
            ResultStatus::APPROVED
        );

        $doc = app(DocumentService::class)->issueDocument($approved, $psychologist, 'certificate_id');
        $this->assertInstanceOf(Document::class, $doc);

        // Public verification page works
        $this->get('/verifikasi?code='.$doc->verification_code)
            ->assertOk()
            ->assertSee($doc->document_number);

        // Unauthorized participant cannot download another participant's PDF
        $otherParticipant = User::where('email', 'student@example.com')->firstOrFail();
        $this->actingAs($otherParticipant)
            ->get(route('documents.download', $doc->id))
            ->assertForbidden();

        // Owner can download
        $this->actingAs($user)
            ->get(route('documents.download', $doc->id))
            ->assertOk();
    }
}
