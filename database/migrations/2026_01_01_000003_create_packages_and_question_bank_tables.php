<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_packages', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('slug')->unique();
            $table->string('name_id');
            $table->string('name_en');
            $table->string('target_category', 32)->index(); // cpmi | student | professional
            $table->text('description_id');
            $table->text('description_en');
            $table->json('documents_included_id');
            $table->json('documents_included_en');
            $table->decimal('price_idr', 12, 2);
            $table->unsignedInteger('duration_minutes');
            $table->boolean('is_bilingual')->default(false);
            $table->boolean('requires_live_proctor')->default(false);
            $table->unsignedSmallInteger('sla_hours')->default(6);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('test_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_package_id')->constrained('test_packages')->cascadeOnDelete();
            $table->string('code', 32);
            $table->string('title_id');
            $table->string('title_en');
            $table->text('instruction_id');
            $table->text('instruction_en');
            $table->string('instruction_image_path')->nullable();
            $table->string('dimension_key', 48); // e.g., cognitive, emotional_stability, adaptability, integrity
            $table->string('scoring_method', 32)->default('sum'); // sum | correct_count | reverse_likert
            $table->unsignedInteger('duration_minutes');
            $table->boolean('randomize_questions')->default(true);
            $table->decimal('norm_mean', 8, 2)->default(50);
            $table->decimal('norm_sd', 8, 2)->default(10);
            $table->decimal('weight', 5, 2)->default(1.0);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['test_package_id', 'code']);
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_section_id')->constrained('test_sections')->cascadeOnDelete();
            $table->string('type', 24)->default('multiple_choice'); // multiple_choice | likert | true_false | short_text
            $table->text('prompt_id');
            $table->text('prompt_en')->nullable();
            $table->string('image_path')->nullable();
            $table->json('options_json')->nullable(); // [{key:'A', text_id:'..', text_en:'..', score:1}]
            $table->string('correct_answer')->nullable();
            $table->boolean('is_reverse_scored')->default(false);
            $table->decimal('score_weight', 5, 2)->default(1.0);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('scoring_norms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_section_id')->constrained('test_sections')->cascadeOnDelete();
            $table->string('label_id');
            $table->string('label_en');
            $table->decimal('min_standard_score', 6, 2);
            $table->decimal('max_standard_score', 6, 2);
            $table->string('category_code', 32); // very_high | high | average | low | risk
            $table->text('interpretation_template_id');
            $table->text('interpretation_template_en');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scoring_norms');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('test_sections');
        Schema::dropIfExists('test_packages');
    }
};
