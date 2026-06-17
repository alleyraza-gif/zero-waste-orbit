<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('food_listings', function (Blueprint $table) {
            $table->string('pickup_otp')->nullable()->after('assigned_at');
            $table->timestamp('otp_verified_at')->nullable()->after('pickup_otp');
        });
    }

    public function down(): void
    {
        Schema::table('food_listings', function (Blueprint $table) {
            $table->dropColumn(['pickup_otp', 'otp_verified_at']);
        });
    }
};