<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beranda_services', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 150);
            $table->text('description');
            $table->string('image');
            $table->string('image_alt', 180);
            $table->string('category', 80)->default('Jasa');
            $table->text('process')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beranda_services');
    }
};