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
        Schema::table('user_tests', function (Blueprint $table) {
            if (!Schema::hasColumn('user_tests', 'phone')) {
                $table->string('phone')->nullable();
            }
            if (!Schema::hasColumn('user_tests', 'is_active')) {
                $table->boolean('is_active')->default(1);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_tests', function (Blueprint $table) {
            $table->dropColumn(['phone', 'is_active']);
        });
    }
};
