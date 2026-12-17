<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_service_contents', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 80)->unique();

            $table->string('hero_eyebrow', 100);
            $table->string('hero_title_first', 150);
            $table->string('hero_title_second', 150);
            $table->text('hero_description');
            $table->string('hero_image')->nullable();
            $table->string('hero_image_alt', 180);
            $table->string('hero_primary_label', 100);
            $table->string('hero_secondary_label', 100);

            $table->string('products_eyebrow', 100);
            $table->string('products_title', 180);
            $table->text('products_description');

            $table->string('services_eyebrow', 100);
            $table->string('services_title', 180);
            $table->text('services_description');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_service_contents');
    }
};