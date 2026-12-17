<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pmes', function (Blueprint $table) {
            if (!Schema::hasColumn('pmes', 'logo')) {
                $table->string('logo')->nullable()->after('company_name');
            }
            if (!Schema::hasColumn('pmes', 'cover_image')) {
                $table->string('cover_image')->nullable()->after('logo');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pmes', function (Blueprint $table) {
            $table->dropColumn(['logo', 'cover_image']);
        });
    }
};

