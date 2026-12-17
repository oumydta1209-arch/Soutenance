<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pme_id')->constrained('pmes')->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->string('title')->nullable();
            $table->text('description');
            $table->string('address');
            $table->date('requested_date');
            $table->string('budget')->nullable();
            $table->string('phone');
            $table->string('status')->default('pending'); // pending, accepted, in_progress, completed, refused, cancelled
            $table->text('pme_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};

