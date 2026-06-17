<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('food_listings', function (Blueprint $table) {

            $table->foreignId('volunteer_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->integer('picked_quantity')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('food_listings', function (Blueprint $table) {

            $table->dropForeign(['volunteer_id']);
            $table->dropColumn([
                'volunteer_id',
                'assigned_at',
                'completed_at',
                'picked_quantity'
            ]);
        });
    }
};