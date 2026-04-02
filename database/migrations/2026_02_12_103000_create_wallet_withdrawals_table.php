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
        // Add UPI ID to users table
        if (!Schema::hasColumn('users', 'upi_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('upi_id')->nullable()->after('phone');
            });
        }

        // Create wallet_withdrawals table
        if (!Schema::hasTable('wallet_withdrawals')) {
            Schema::create('wallet_withdrawals', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('wallet_id');
                $table->decimal('amount', 10, 2);
                $table->string('upi_id');
                $table->string('status')->default('pending'); // pending, approved, rejected, completed
                $table->text('remarks')->nullable();
                $table->string('transaction_reference')->nullable();
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('wallet_id')->references('id')->on('wallets')->onDelete('cascade');
                $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_withdrawals');

        if (Schema::hasColumn('users', 'upi_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('upi_id');
            });
        }
    }
};
