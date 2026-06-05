<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();

            // Digital Marketing
            $table->text('hero_desc_digital')->nullable();
            // SERVICES
            $table->text('services_desc_digital')->nullable();

            // WHY CHOOSE
            $table->text('choose_desc_digital')->nullable();
            $table->text('card_desc_1')->nullable();
            $table->text('card_desc_2')->nullable();
            $table->text('card_desc_3')->nullable();
            $table->text('card_desc_4')->nullable();
            $table->text('card_desc_5')->nullable();
            $table->text('card_desc_6')->nullable();

            // Review
            $table->text('review_desc_digital')->nullable();
            $table->string('review_title_1')->nullable();
            $table->string('review_subtitle_1')->nullable();
            $table->text('review_desc_1')->nullable();
            $table->string('review_title_2')->nullable();
            $table->string('review_subtitle_2')->nullable();
            $table->text('review_desc_2')->nullable();
            $table->string('review_title_3')->nullable();
            $table->string('review_subtitle_3')->nullable();
            $table->text('review_desc_3')->nullable();

            // CTA
            $table->text('cta_text')->nullable();

            // detailed-services 
            $table->text('step_desc_1')->nullable();
            $table->text('step_desc_2')->nullable();
            $table->text('step_desc_3')->nullable();
            $table->text('step_desc_4')->nullable();
            $table->text('step_desc_5')->nullable();

            // Artificial Intelligence
            $table->text('hero_desc_AI')->nullable();
            // SERVICES
            $table->text('services_desc_AI')->nullable();

            // WHY CHOOSE
            $table->text('choose_desc_AI')->nullable();
            $table->text('ai_card_desc_1')->nullable();
            $table->text('ai_card_desc_2')->nullable();
            $table->text('ai_card_desc_3')->nullable();
            $table->text('ai_card_desc_4')->nullable();
            $table->text('ai_card_desc_5')->nullable();
            $table->text('ai_card_desc_6')->nullable();

            // Review
            $table->text('review_desc_AI')->nullable();
            $table->string('ai_review_title_1')->nullable();
            $table->string('ai_review_subtitle_1')->nullable();
            $table->text('ai_review_desc_1')->nullable();
            $table->string('ai_review_title_2')->nullable();
            $table->string('ai_review_subtitle_2')->nullable();
            $table->text('ai_review_desc_2')->nullable();
            $table->string('ai_review_title_3')->nullable();
            $table->string('ai_review_subtitle_3')->nullable();
            $table->text('ai_review_desc_3')->nullable();
            // CTA
            $table->text('ai_cta_text')->nullable();

            // detailed-services 
            $table->text('ai_step_desc_1')->nullable();
            $table->text('ai_step_desc_2')->nullable();
            $table->text('ai_step_desc_3')->nullable();
            $table->text('ai_step_desc_4')->nullable();
            $table->text('ai_step_desc_5')->nullable();

            
            // Software Development
            $table->text('hero_desc_SD')->nullable();
            // SERVICES
            $table->text('services_desc_SD')->nullable();

            // WHY CHOOSE
            $table->text('choose_desc_SD')->nullable();
            $table->text('sd_card_desc_1')->nullable();
            $table->text('sd_card_desc_2')->nullable();
            $table->text('sd_card_desc_3')->nullable();
            $table->text('sd_card_desc_4')->nullable();
            $table->text('sd_card_desc_5')->nullable();
            $table->text('sd_card_desc_6')->nullable();

            // Review
            $table->text('review_desc_SD')->nullable();
            $table->string('sd_review_title_1')->nullable();
            $table->string('sd_review_subtitle_1')->nullable();
            $table->text('sd_review_desc_1')->nullable();
            $table->string('sd_review_title_2')->nullable();
            $table->string('sd_review_subtitle_2')->nullable();
            $table->text('sd_review_desc_2')->nullable();
            $table->string('sd_review_title_3')->nullable();
            $table->string('sd_review_subtitle_3')->nullable();
            $table->text('sd_review_desc_3')->nullable();
            // CTA
            $table->text('sd_cta_text')->nullable();

            // detailed-services 
            $table->text('sd_step_desc_1')->nullable();
            $table->text('sd_step_desc_2')->nullable();
            $table->text('sd_step_desc_3')->nullable();
            $table->text('sd_step_desc_4')->nullable();
            $table->text('sd_step_desc_5')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
