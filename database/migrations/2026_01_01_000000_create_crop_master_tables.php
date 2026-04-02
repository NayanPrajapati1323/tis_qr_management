<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('crop_master', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('product_id')->nullable();
            $table->foreignId('category_id')->nullable();
            $table->string('type')->nullable();
            $table->text('description')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('created_by')->nullable();
            $table->foreignId('created_by_id')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('qr_code')->nullable();
            $table->timestamps();
        });

        Schema::create('crop_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crop_id')->constrained('crop_master')->onDelete('cascade');
            $table->string('additional_thumbnail', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('crop_qr_languages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crop_id')->constrained('crop_master')->onDelete('cascade');
            $table->foreignId('language_id')->nullable();
            $table->text('content')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
        Schema::create('crop_languages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crop_id')->nullable(); // Typically relates to Product ID
            $table->foreignId('language_id')->nullable();
            $table->longText('content')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crop_qr_languages');
        Schema::dropIfExists('crop_images');
        Schema::dropIfExists('crop_master');
    }
};
