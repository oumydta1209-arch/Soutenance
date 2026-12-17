<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // Statut de disponibilité : 'available' (Disponible immédiatement), 'on_appointment' (Sur rendez-vous), 'unavailable' (Indisponible temporairement)
            $table->string('availability')->default('available')->after('price');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('availability');
        });
    }
};

