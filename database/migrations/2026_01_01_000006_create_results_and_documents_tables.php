<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_session_id')->unique()->constrained('exam_sessions')->cascadeOnDelete();
            $table->foreignId('participant_id')->constrained('participants')->cascadeOnDelete();
            $table->foreignId('psychologist_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 32)->default('pending_review')->index();
            $table->json('raw_scores'); // per dimension/section
            $table->json('standard_scores'); // T-score & percentile per dimension
            $table->decimal('overall_score', 6, 2)->default(0);
            $table->string('auto_recommendation', 48)->nullable(); // recommended | recommended_with_notes | not_recommended
            $table->text('auto_summary_id')->nullable();
            $table->text('auto_summary_en')->nullable();
            // Psychologist final decision (FR-39, FR-42)
            $table->string('final_recommendation', 48)->nullable();
            $table->text('interpretation_id')->nullable();
            $table->text('interpretation_en')->nullable();
            $table->text('recommendation_notes_id')->nullable();
            $table->text('recommendation_notes_en')->nullable();
            $table->boolean('needs_review_flag')->default(false);
            $table->unsignedInteger('version')->default(1);
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('result_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_result_id')->constrained('test_results')->cascadeOnDelete();
            $table->foreignId('changed_by')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->json('previous_snapshot');
            $table->json('new_snapshot');
            $table->text('change_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('document_number', 64)->unique();
            $table->string('verification_code', 32)->unique();
            $table->foreignId('test_result_id')->constrained('test_results')->cascadeOnDelete();
            $table->foreignId('participant_id')->constrained('participants')->cascadeOnDelete();
            $table->foreignId('signed_by')->constrained('users')->restrictOnDelete();
            $table->string('document_type', 40); // certificate_id | full_report_id | full_report_en | full_report_bilingual
            $table->string('language', 8)->default('id');
            $table->string('status', 24)->default('issued')->index();
            $table->string('pdf_path'); // private S3 path
            $table->string('sha256_hash', 64);
            $table->timestamp('issued_at');
            $table->timestamp('valid_until')->nullable();
            $table->unsignedInteger('download_count')->default(0);
            $table->foreignId('replaces_document_id')->nullable()->constrained('documents')->nullOnDelete();
            $table->foreignId('revoked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('revoked_at')->nullable();
            $table->text('revocation_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('document_verification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->nullable()->constrained('documents')->nullOnDelete();
            $table->string('queried_code', 64);
            $table->boolean('is_valid')->default(false);
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('verified_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_verification_logs');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('result_revisions');
        Schema::dropIfExists('test_results');
    }
};
