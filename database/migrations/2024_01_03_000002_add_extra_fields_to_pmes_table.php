<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pmes', function (Blueprint $table) {
            $table->text('description')->nullable()->after('region');
            $table->unsignedSmallInteger('years_experience')->nullable()->after('description');
            $table->string('address')->nullable()->after('years_experience');
            $table->string('intervention_zone')->nullable()->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('pmes', function (Blueprint $table) {
            $table->dropColumn(['description', 'years_experience', 'address', 'intervention_zone']);
        });
    }
};
