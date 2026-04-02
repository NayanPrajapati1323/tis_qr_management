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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'available_qr')) {
                $table->integer('available_qr')->default(0);
            }
            if (!Schema::hasColumn('users', 'total_qr')) {
                $table->integer('total_qr')->default(0);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'available_qr')) {
                $table->dropColumn('available_qr');
            }
            if (Schema::hasColumn('users', 'total_qr')) {
                $table->dropColumn('total_qr');
            }
        });
    }
};
