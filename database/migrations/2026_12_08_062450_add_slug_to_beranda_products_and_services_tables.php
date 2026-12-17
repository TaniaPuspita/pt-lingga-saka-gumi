<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beranda_products', function (Blueprint $table): void {
            $table->string('slug', 180)->nullable()->unique();
        });

        Schema::table('beranda_services', function (Blueprint $table): void {
            $table->string('slug', 180)->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('beranda_products', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });

        Schema::table('beranda_services', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};