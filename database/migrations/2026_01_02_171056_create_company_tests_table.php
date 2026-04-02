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
        if (!Schema::hasTable('companies_test')) {
            Schema::create('companies_test', function (Blueprint $table) {
                $table->integer('id')->autoIncrement();
                $table->string('name', 100);
                $table->string('email', 150)->unique('unique_company_email');
                $table->text('address')->nullable();
                $table->string('state', 100)->nullable();
                $table->string('pincode', 10)->nullable();
                $table->string('customer_care_number_1', 20)->nullable();
                $table->string('customer_care_number_2', 20)->nullable();
                $table->string('logo', 255)->nullable();
                $table->string('gst_number', 20)->nullable();
                $table->string('pancard', 20)->nullable();
                $table->string('created_by', 50)->nullable();
                $table->integer('created_by_id')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_tests');
    }
};
