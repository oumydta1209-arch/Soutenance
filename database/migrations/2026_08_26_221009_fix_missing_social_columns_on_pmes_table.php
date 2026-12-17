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
        Schema::table('pmes', function (Blueprint $table) {
            if (!Schema::hasColumn('pmes', 'linkedin')) {
                $table->string('linkedin')->nullable()->after('tiktok');
            }
            if (!Schema::hasColumn('pmes', 'x')) {
                $table->string('x')->nullable()->after('linkedin');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pmes', function (Blueprint $table) {
            if (Schema::hasColumn('pmes', 'x')) {
                $table->dropColumn('x');
            }
            if (Schema::hasColumn('pmes', 'linkedin')) {
                $table->dropColumn('linkedin');
            }
        });
    }
};
