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
        // Create user_referrals table to track referral relationships
        if (!Schema::hasTable('user_referrals')) {
            Schema::create('user_referrals', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id'); // The user who was referred
                $table->unsignedBigInteger('referrer_id'); // The user who referred them
                $table->timestamps();

                // Add foreign keys
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('referrer_id')->references('id')->on('users')->onDelete('cascade');

                // Ensure a user can only be referred once
                $table->unique('user_id');
            });
        }


        // Migrate existing data from users.referrer_id to user_referrals table
        if (Schema::hasColumn('users', 'referrer_id')) {
            // Use Eloquent to migrate data safely
            $usersWithReferrers = DB::table('users')
                ->whereNotNull('referrer_id')
                ->select('id', 'referrer_id', 'created_at', 'updated_at')
                ->get();

            foreach ($usersWithReferrers as $user) {
                DB::table('user_referrals')->insert([
                    'user_id' => $user->id,
                    'referrer_id' => $user->referrer_id,
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                ]);
            }

            // Drop referrer_id column from users table
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('referrer_id');
            });
        }

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add referrer_id back to users table
        if (!Schema::hasColumn('users', 'referrer_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('referrer_id')->nullable()->after('id');
            });
        }

        // Migrate data back from user_referrals to users.referrer_id
        if (Schema::hasTable('user_referrals')) {
            $referralRecords = DB::table('user_referrals')->get();

            foreach ($referralRecords as $record) {
                DB::table('users')
                    ->where('id', $record->user_id)
                    ->update(['referrer_id' => $record->referrer_id]);
            }
        }

        // Drop user_referrals table
        Schema::dropIfExists('user_referrals');
    }

};
