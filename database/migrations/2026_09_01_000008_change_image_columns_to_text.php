<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pmes', function (Blueprint $table) {
            $table->longText('logo')->nullable()->change();
            $table->longText('cover_image')->nullable()->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->longText('avatar')->nullable()->change();
        });

        Schema::table('services', function (Blueprint $table) {
            $table->longText('image')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pmes', function (Blueprint $table) {
            $table->string('logo', 500)->nullable()->change();
            $table->string('cover_image', 500)->nullable()->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar', 500)->nullable()->change();
        });

        Schema::table('services', function (Blueprint $table) {
            $table->string('image', 500)->nullable()->change();
        });
    }
};

