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
        if (Schema::hasColumn('users', 'ip_address')) {
            DB::statement('ALTER TABLE users MODIFY ip_address VARCHAR(45) NULL');
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->string('ip_address', 45)->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverting it might not be strictly necessary since we just fixed a bad datatype.
    }
};
