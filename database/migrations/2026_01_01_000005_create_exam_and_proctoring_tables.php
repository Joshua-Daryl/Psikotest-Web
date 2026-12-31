<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_sessions', function (Blueprint $table) {
            $table->id();
            $table->uuid('session_uuid')->unique();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->foreignId('participant_id')->constrained('participants')->cascadeOnDelete();
            $table->foreignId('test_package_id')->constrained('test_packages')->restrictOnDelete();
            $table->foreignId('proctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 32)->default('scheduled')->index();
            $table->string('language', 5)->default('id');
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->unsignedInteger('current_section_index')->default(0);
            $table->json('question_order_map')->nullable(); // randomized IDs per section (FR-32)
            $table->json('section_timestamps')->nullable(); // started_at, finished_at, duration_sec per section (FR-35)
            // Identity check
            $table->string('entry_selfie_path')->nullable();
            $table->decimal('face_match_score', 5, 2)->nullable();
            $table->boolean('identity_matched')->default(false);
            // Proctoring summary
            $table->unsignedSmallInteger('violation_count')->default(0);
            $table->unsignedSmallInteger('snapshot_count')->default(0);
            $table->timestamp('last_heartbeat_at')->nullable();
            $table->string('client_ip', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        Schema::create('exam_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_session_id')->constrained('exam_sessions')->cascadeOnDelete();
            $table->foreignId('test_section_id')->constrained('test_sections')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->text('answer_value');
            $table->decimal('earned_score', 6, 2)->nullable();
            $table->timestamp('answered_at');
            $table->timestamps();
            $table->unique(['exam_session_id', 'question_id']);
        });

        Schema::create('proctoring_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_session_id')->constrained('exam_sessions')->cascadeOnDelete();
            $table->string('image_path'); // private S3 path
            $table->unsignedTinyInteger('detected_faces')->default(1);
            $table->boolean('is_flagged')->default(false);
            $table->timestamp('captured_at');
            $table->timestamps();
        });

        Schema::create('proctoring_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_session_id')->constrained('exam_sessions')->cascadeOnDelete();
            $table->string('event_type', 32)->index();
            $table->unsignedTinyInteger('severity')->default(1);
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('occurred_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proctoring_logs');
        Schema::dropIfExists('proctoring_snapshots');
        Schema::dropIfExists('exam_answers');
        Schema::dropIfExists('exam_sessions');
    }
};
