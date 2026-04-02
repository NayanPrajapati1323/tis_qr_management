<?php

use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('withdraws', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('shop_id')->nullable();
            $table->float('amount')->default(0);
            $table->string('contact_number')->nullable();
            $table->string('name')->nullable();
            $table->string('withdraw_method')->nullable();
            $table->string('reason')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();

            // Foreign key constraints commented out due to potential issues
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            // $table->foreign('shop_id')->references('id')->on('shops')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdraws');
    }
};
