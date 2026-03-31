<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
      public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('model');
            $table->string('category');
            $table->string('image')->nullable();
            $table->string('brand');
            $table->string('fuel_type');
            $table->string('transmission');
            $table->decimal('price_per_day', 10, 2);
            $table->decimal('price_10_days', 10, 2)->nullable();
            $table->decimal('price_20_days', 10, 2)->nullable();
            $table->decimal('price_30_days', 10, 2)->nullable();
            $table->decimal('price_60_days', 10, 2)->nullable();
            $table->json('features')->nullable();
            $table->boolean('available')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
