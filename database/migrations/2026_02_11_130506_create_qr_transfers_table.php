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
        Schema::create('qr_transfers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('from_company_id')->nullable();
            $table->unsignedBigInteger('to_company_id');
            $table->integer('quantity');
            $table->string('status')->default('completed'); // pending, completed, cancelled
            $table->text('notes')->nullable();
            // $table->foreign('from_company_id')->references('id')->on('users')->onDelete('set null');
            // $table->foreign('to_company_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qr_transfers');
    }
};
