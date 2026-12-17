<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pme_id')->constrained('pmes')->cascadeOnDelete();
            $table->timestamp('visited_at')->useCurrent();
            $table->timestamps();

            // Une seule ligne par couple (client, PME) : on la met à jour à chaque revisite
            $table->unique(['client_id', 'pme_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
