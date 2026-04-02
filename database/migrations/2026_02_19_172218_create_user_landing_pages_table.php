<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_landing_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

            // Hero Section
            $table->string('hero_title')->nullable();
            $table->string('hero_subtitle')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_cta_text')->nullable()->default('View My Products');

            // About Section
            $table->string('about_title')->nullable();
            $table->text('about_description')->nullable();

            // Stats Section (3 stats)
            $table->string('stat1_number')->nullable()->default('100+');
            $table->string('stat1_label')->nullable()->default('Products');
            $table->string('stat2_number')->nullable()->default('5+');
            $table->string('stat2_label')->nullable()->default('Years Experience');
            $table->string('stat3_number')->nullable()->default('500+');
            $table->string('stat3_label')->nullable()->default('Happy Customers');

            // Contact Section
            $table->string('contact_title')->nullable()->default('Get In Touch');
            $table->text('contact_description')->nullable();

            // Theme color (optional override)
            $table->string('primary_color')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_landing_pages');
    }
};
