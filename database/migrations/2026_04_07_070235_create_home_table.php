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
        Schema::create('home', function (Blueprint $table) {
            $table->id();

            // HERO
                // $table->string('hero_title')->nullable();
            $table->text('hero_description')->nullable();

            // SERVICES
                // $table->text('services_title')->nullable();
            $table->text('services_description')->nullable();

            $table->text('ai_description')->nullable();
            $table->text('ai_bottom_text')->nullable();

            $table->text('marketing_description')->nullable();
            $table->text('marketing_bottom_text')->nullable();

            $table->text('development_description')->nullable();
            $table->text('development_bottom_text')->nullable();

            // ABOUT
            $table->text('about_description')->nullable(); 
            $table->text('about_content')->nullable();

            // WHY CHOOSE
            $table->text('why_choose_description')->nullable();
            // $table->text('why_choose_content')->nullable();

            $table->text('feature_desc_1')->nullable();
            $table->text('feature_desc_2')->nullable();
            $table->text('feature_desc_3')->nullable();
            $table->text('feature_desc_4')->nullable();

            // Review
            $table->string('review_title_1')->nullable();
            $table->text('review_desc_1')->nullable();
            $table->string('review_title_2')->nullable();
            $table->text('review_desc_2')->nullable();
            $table->string('review_title_3')->nullable();
            $table->text('review_desc_3')->nullable();

            // PROCESS
            $table->text('process_description')->nullable();
            $table->text('step_desc_1')->nullable();
            $table->text('step_desc_2')->nullable();
            $table->text('step_desc_3')->nullable();
            $table->text('step_desc_4')->nullable();
            $table->text('step_desc_5')->nullable();

            //  Certificates
            $table->text('certificates_text')->nullable();

             // CTA
            $table->text('cta_text')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home');
    }
};
