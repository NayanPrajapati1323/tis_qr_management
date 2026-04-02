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
        Schema::table('payment_orders', function (Blueprint $table) {
            if (Schema::hasColumn('payment_orders', 'quantity') && !Schema::hasColumn('payment_orders', 'sale_limit')) {
                $table->renameColumn('quantity', 'sale_limit');
            }
            if (!Schema::hasColumn('payment_orders', 'total_amount')) {
                $table->decimal('total_amount', 10, 2)->after('plan_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payment_orders', function (Blueprint $table) {
            $table->renameColumn('sale_limit', 'quantity');
            $table->dropColumn('total_amount');
        });
    }
};
