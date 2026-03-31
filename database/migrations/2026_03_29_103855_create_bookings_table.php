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
        Schema::create('bookings', function (Blueprint $table) {
          $table->id();
        $table->foreignId('car_id')->constrained('cars')->onDelete('cascade');
        $table->string('fullname');
        $table->string('email');
        $table->string('phone');
        $table->string('permit');
        $table->string('permit_image');
        $table->string('pickup_location');
        $table->date('start_date');
        $table->date('end_date');
        $table->integer('days');
        $table->decimal('total_price', 10, 2);
        $table->text('description')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
