<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pme_id')->constrained('pmes')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating'); // note de 1 à 5
            $table->text('comment')->nullable();
            $table->timestamps();

            // Un client ne peut laisser qu'un seul avis par PME
            $table->unique(['client_id', 'pme_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
