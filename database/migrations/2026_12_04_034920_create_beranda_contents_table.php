<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beranda_contents', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();

            $table->string('hero_eyebrow', 120);
            $table->string('hero_title_first', 150);
            $table->string('hero_title_second', 150);
            $table->text('hero_description');
            $table->string('hero_primary_label', 100);
            $table->string('hero_secondary_label', 100);
            $table->string('hero_image_alt', 255);
            $table->string('hero_image')->nullable();

            $table->string('about_title', 180);
            $table->text('about_description');
            $table->string('about_location', 180);
            $table->string('about_button_label', 100);
            $table->string('about_image_alt', 255);
            $table->string('about_image')->nullable();

            $table->string('products_eyebrow', 120);
            $table->string('products_title', 180);
            $table->text('products_description');
            $table->string('products_button_label', 100);

            $table->string('services_eyebrow', 120);
            $table->string('services_title', 180);
            $table->text('services_description');
            $table->string('services_button_label', 100);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beranda_contents');
    }
};