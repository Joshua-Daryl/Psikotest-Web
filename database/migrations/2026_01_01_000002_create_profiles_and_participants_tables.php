<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('psychologist_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('full_title_name');
            $table->string('sipp_number', 64)->unique(); // NFR-16
            $table->string('str_number', 64)->nullable();
            $table->string('himpsi_member_id', 64)->nullable();
            $table->string('specialization')->nullable();
            $table->string('signature_path')->nullable(); // S3 private path
            $table->date('license_valid_until')->nullable();
            $table->boolean('is_available')->default(true);
            $table->unsignedInteger('max_daily_reviews')->default(30);
            $table->timestamps();
        });

        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('partner_id')->nullable()->constrained('partners')->nullOnDelete();
            $table->foreignId('assigned_psychologist_id')->nullable()->constrained('users')->nullOnDelete();
            // Sensitive PII encrypted at rest via Eloquent casts (NFR-07 / UU PDP)
            $table->text('nik_encrypted');
            $table->string('nik_hash', 64)->unique();
            $table->text('passport_encrypted')->nullable();
            $table->string('full_name_ktp');
            $table->date('date_of_birth');
            $table->enum('gender', ['L', 'P'])->nullable();
            $table->string('last_education', 64)->nullable();
            $table->string('category', 32)->default('cpmi')->index();
            $table->string('destination_country', 100)->index();
            $table->string('program_type', 120);
            $table->string('domicile_city', 100)->nullable();
            $table->text('address')->nullable();
            // Identity verification files (stored in private S3 disk)
            $table->string('ktp_photo_path')->nullable();
            $table->string('selfie_photo_path')->nullable();
            $table->timestamp('identity_verified_at')->nullable();
            $table->string('identity_verification_note')->nullable();
            $table->boolean('profile_locked')->default(false); // FR-07
            // UU PDP Explicit Consent (NFR-14)
            $table->timestamp('pdp_consent_at')->nullable();
            $table->string('pdp_consent_ip', 45)->nullable();
            $table->string('pdp_consent_version', 16)->default('1.0');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('otp_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('identifier'); // email or whatsapp
            $table->string('channel', 16); // whatsapp | email
            $table->string('purpose', 32)->default('registration');
            $table->string('code_hash');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('expires_at');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->index(['identifier', 'purpose']);
        });

        Schema::create('data_privacy_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('request_type', 24); // access | correction | deletion
            $table->text('description')->nullable();
            $table->string('status', 24)->default('pending'); // pending | approved | rejected | completed
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('resolution_note')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_privacy_requests');
        Schema::dropIfExists('otp_codes');
        Schema::dropIfExists('participants');
        Schema::dropIfExists('psychologist_profiles');
    }
};
