<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Make the legacy created_by_id column nullable so products can be
            // created without it — the new `created_by` FK column handles this now.
            if (Schema::hasColumn('products', 'created_by_id')) {
                $table->unsignedBigInteger('created_by_id')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'created_by_id')) {
                $table->unsignedBigInteger('created_by_id')->nullable(false)->change();
            }
        });
    }
};
