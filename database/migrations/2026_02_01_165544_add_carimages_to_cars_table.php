<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  
     public function up(): void {
        Schema::table('cars', function (Blueprint $table) {
            $table->json('carimages')->nullable()->after('image'); // JSON array of images
        });
    }

    public function down(): void {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropColumn('carimages');
        });
    }
};
