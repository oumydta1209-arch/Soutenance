<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pme_id')->constrained('pmes')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['client_id', 'pme_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
