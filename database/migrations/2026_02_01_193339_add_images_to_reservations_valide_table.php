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
        Schema::table('reservations_valide', function (Blueprint $table) {
        $table->json('images')->nullable()->after('permit_image'); // images upload client
        $table->json('etatvoiture_images')->nullable()->after('images'); // état voiture
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
          Schema::table('reservations_valide', function (Blueprint $table) {
        $table->dropColumn('images');
        $table->dropColumn('etatvoiture_images');
    });
    }
};
