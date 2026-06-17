<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('food_listings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('food_name');
            $table->string('quantity');
            $table->string('address');

            $table->dateTime('available_from');
            $table->dateTime('available_to');

            $table->string('food_image')->nullable();

            $table->string('status')->default('pending'); // pending, approved, completed, expired

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food_listings');
    }
};