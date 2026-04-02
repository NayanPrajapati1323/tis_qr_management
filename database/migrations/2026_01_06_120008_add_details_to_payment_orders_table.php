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
        Schema::table('payment_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('approved_by')->nullable()->after('status');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->string('payment_mode')->nullable()->after('approved_at'); // online, cash
            $table->string('transaction_id')->nullable()->after('payment_mode');
            $table->string('ip_address')->nullable()->after('transaction_id');
            $table->timestamp('order_date')->nullable()->after('created_at');
        });

        // Update status enum to include new values requested
        // distinct statuses: pending, reject, approve, inProcess
        // retaining existing pending, complete, failed to avoid data loss if any
        DB::statement("ALTER TABLE payment_orders MODIFY COLUMN status ENUM('pending', 'reject', 'approve', 'inProcess', 'complete', 'failed') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_orders', function (Blueprint $table) {
            $table->dropColumn(['approved_by', 'approved_at', 'payment_mode', 'transaction_id', 'ip_address', 'order_date']);
        });

        // Revert status enum (be careful with data loss if new statuses were used)
        DB::statement("ALTER TABLE payment_orders MODIFY COLUMN status ENUM('pending', 'complete', 'failed') DEFAULT 'pending'");
    }
};
