<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->text('question');
            $table->text('answer');
            $table->string('category')->nullable();
            $table->string('page')->default('home');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Seed original 6 homepage FAQs
        $faqs = [
            [
                'question' => 'What services does ZENSOL Tech offer?',
                'answer' => '<p>We offer three core services: Digital Marketing (SEO, paid ads, social media, CRO), Custom Software Development (websites, mobile apps, SaaS, APIs), and Artificial Intelligence (automation, predictive analytics, custom AI tools). We\'re based in Boise, Idaho and serve clients across the United States.</p>',
                'category' => 'services',
                'page' => 'home',
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Who is behind ZENSOL Tech?',
                'answer' => '<p>ZENSOL Tech was founded by Muhammad Umar Javid, a 7-year veteran in software development and digital marketing. The company is powered by TechnoSofts, a software development house with 15+ years of engineering experience and a 50+ person team.</p>',
                'category' => 'process',
                'page' => 'home',
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Do you work with businesses outside of Boise, Idaho?',
                'answer' => '<p>Absolutely. While we\'re headquartered in Boise, Idaho, we work with businesses across the entire United States. Our remote-first model means geography is never a limitation — we\'ve delivered results for clients in multiple states and industries.</p>',
                'category' => 'process',
                'page' => 'home',
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'How is ZENSOL Tech different from other digital agencies?',
                'answer' => '<p>Most agencies are either marketing-focused or tech-focused. We\'re both. Our team combines software engineers, AI developers, and marketing strategists under one roof — which means your campaigns and your technology actually work together, not in silos.</p>',
                'category' => 'process',
                'page' => 'home',
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'How long before I see results?',
                'answer' => '<p>For SEO, most clients see measurable ranking improvements within 60–90 days. Paid media campaigns can generate leads within the first two weeks. Software projects are delivered on milestone-based timelines, typically 8–16 weeks depending on scope.</p>',
                'category' => 'pricing',
                'page' => 'home',
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Do you work with startups or only established businesses?',
                'answer' => '<p>Both. We\'ve helped early-stage startups build their first digital presence and helped established businesses overhaul their entire tech and marketing stack. We scale our approach to fit your stage, your budget, and your goals.</p>',
                'category' => 'pricing',
                'page' => 'home',
                'sort_order' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('faqs')->insert($faqs);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
