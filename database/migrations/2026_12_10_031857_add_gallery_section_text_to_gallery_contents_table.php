<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gallery_contents', function (Blueprint $table): void {
            $table->string('products_title', 150)->nullable();
            $table->text('products_description')->nullable();
            $table->string('services_title', 150)->nullable();
            $table->text('services_description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('gallery_contents', function (Blueprint $table): void {
            $table->dropColumn([
                'products_title',
                'products_description',
                'services_title',
                'services_description',
            ]);
        });
    }
};