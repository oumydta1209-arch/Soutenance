<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pmes', function (Blueprint $table) {
            $table->string('facebook')->nullable()->after('website');
            $table->string('instagram')->nullable()->after('facebook');
            $table->string('tiktok')->nullable()->after('instagram');
            $table->text('opening_hours')->nullable()->after('tiktok');
            $table->json('gallery')->nullable()->after('opening_hours');
        });
    }

    public function down(): void
    {
        Schema::table('pmes', function (Blueprint $table) {
            $table->dropColumn(['facebook', 'instagram', 'tiktok', 'opening_hours', 'gallery']);
        });
    }
};
