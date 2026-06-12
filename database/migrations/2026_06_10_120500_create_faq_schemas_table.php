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
        Schema::create('faq_schemas', function (Blueprint $table) {
            $table->id();
            $table->string('page')->unique(); // page slug/route name (e.g. 'home', 'digital-marketing')
            $table->boolean('is_enabled')->default(true);
            $table->text('custom_schema')->nullable(); // custom JSON-LD schema block
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faq_schemas');
    }
};
