<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add referrer_id to users table to track who referred whom
        if (!Schema::hasColumn('users', 'referrer_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('referrer_id')->nullable()->after('id');
                // Using set null on delete so user record remains if referrer deleted
                // $table->foreign('referrer_id')->references('id')->on('users')->onDelete('set null');
            });
        }

        // Table for tracking rewards (discounts earned)
        if (!Schema::hasTable('referral_rewards')) {
            Schema::create('referral_rewards', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id'); // Who earned the reward (User 1)
                $table->unsignedBigInteger('source_user_id')->nullable(); // Who made the purchase (User 2)
                $table->decimal('amount', 10, 2); // The reward amount
                $table->decimal('purchase_amount', 10, 2)->nullable(); // The original purchase amount
                $table->string('status')->default('pending'); // pending, approved, utilized
                // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                // $table->foreign('source_user_id')->references('id')->on('users')->onDelete('set null');
                $table->timestamps();
            });
        }

        // Table for referral module settings (managed by Role 1 & 2)
        if (!Schema::hasTable('referral_settings')) {
            Schema::create('referral_settings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('role_id')->nullable(); // Who configured it
                $table->decimal('discount_percentage', 5, 2)->default(2.00);
                $table->longText('terms_conditions')->nullable();
                $table->timestamps();
            });

            // Seed default setting
            DB::table('referral_settings')->insert([
                'discount_percentage' => 2.00,
                'terms_conditions' => 'Referral Terms and Conditions...',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referral_settings');
        Schema::dropIfExists('referral_rewards');
        if (Schema::hasColumn('users', 'referrer_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('referrer_id');
            });
        }
    }
};
