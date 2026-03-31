<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations_valide', function (Blueprint $table) {
            $table->string('permit')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reservations_valide', function (Blueprint $table) {
            $table->dropColumn('permit');
        });
    }
};
