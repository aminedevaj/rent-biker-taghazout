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
    Schema::create('reservations_valide', function (Blueprint $table) {
        $table->id();
        $table->string('fullname');
        $table->string('phone');
        $table->text('car');
        $table->integer('days');
        $table->string('permit_image')->nullable();
        $table->date('start_date');
        $table->date('end_date');
        $table->text('message')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations_valide');
    }
};
