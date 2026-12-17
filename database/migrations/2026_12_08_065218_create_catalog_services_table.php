<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catalog_services', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 180)->unique();
            $table->string('title', 150);
            $table->text('description');
            $table->string('image');
            $table->string('image_alt', 180);
            $table->string('category', 80)->default('Jasa');
            $table->text('process')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->string('eyebrow', 180);
            $table->string('title_first', 150);
            $table->string('title_second', 150);
            $table->string('detail_heading', 180);
            $table->text('detail_description');
            $table->string('detail_image')->nullable();
            $table->string('detail_image_alt', 180)->nullable();
            $table->json('highlights')->nullable();
            $table->json('information')->nullable();
            $table->json('steps')->nullable();

            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_services');
    }
};