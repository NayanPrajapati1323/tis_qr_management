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
        Schema::table('qr_transfers', function (Blueprint $table) {
            $table->unsignedBigInteger('to_company_id')->nullable()->change();
            $table->decimal('price', 10, 2)->nullable()->after('quantity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qr_transfers', function (Blueprint $table) {
            $table->unsignedBigInteger('to_company_id')->nullable(false)->change();
            $table->dropColumn('price');
        });
    }
};
