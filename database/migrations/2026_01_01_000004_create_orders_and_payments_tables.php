<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 40)->unique();
            $table->foreignId('participant_id')->constrained('participants')->cascadeOnDelete();
            $table->foreignId('test_package_id')->constrained('test_packages')->restrictOnDelete();
            $table->foreignId('partner_id')->nullable()->constrained('partners')->nullOnDelete();
            $table->string('currency', 5)->default('IDR');
            $table->decimal('exchange_rate', 12, 4)->default(1);
            $table->decimal('amount_idr', 12, 2);
            $table->decimal('amount_charged', 12, 2);
            $table->string('status', 32)->default('pending')->index();
            $table->string('payment_gateway', 32)->nullable(); // midtrans | xendit | paypal | partner_term
            $table->string('payment_method', 48)->nullable(); // qris | va | ewallet | card | paypal
            $table->string('gateway_reference')->nullable()->index();
            $table->text('payment_url')->nullable();
            $table->boolean('terms_accepted')->default(false);
            $table->timestamp('terms_accepted_at')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->boolean('start_immediately')->default(true);
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('due_date')->nullable(); // For partner credit term
            $table->string('invoice_number', 48)->nullable()->unique();
            $table->string('invoice_pdf_path')->nullable();
            $table->text('refund_reason')->nullable();
            $table->decimal('refund_amount', 12, 2)->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('gateway', 32);
            $table->string('event_type', 64);
            $table->string('external_transaction_id')->nullable()->index();
            $table->string('status', 32);
            $table->decimal('gross_amount', 12, 2)->default(0);
            $table->json('payload')->nullable();
            $table->boolean('signature_valid')->default(false);
            $table->timestamps();
        });

        Schema::create('partner_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 48)->unique();
            $table->foreignId('partner_id')->constrained('partners')->cascadeOnDelete();
            $table->unsignedInteger('participant_count')->default(0);
            $table->decimal('total_amount_idr', 14, 2)->default(0);
            $table->string('status', 24)->default('unpaid'); // unpaid | paid | overdue
            $table->date('due_date');
            $table->timestamp('paid_at')->nullable();
            $table->string('payment_reference')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_invoices');
        Schema::dropIfExists('payment_transactions');
        Schema::dropIfExists('orders');
    }
};
