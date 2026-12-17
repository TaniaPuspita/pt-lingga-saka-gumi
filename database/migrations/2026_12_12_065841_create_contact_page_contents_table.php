<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_page_contents', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();

            // Hero Kontak
            $table->string('hero_eyebrow', 100);
            $table->string('hero_title_first', 150);
            $table->string('hero_title_second', 150)->nullable();
            $table->text('hero_description');
            $table->string('hero_image')->nullable();
            $table->string('hero_image_alt', 180)->nullable();
            $table->string('hero_primary_label', 80);

            // Pengantar informasi kontak
            $table->string('contact_eyebrow', 100);
            $table->string('contact_heading', 150);
            $table->text('contact_description');

            // Pengantar formulir WhatsApp
            $table->string('form_badge', 80);
            $table->string('form_heading', 180);
            $table->text('form_description');
            $table->string('form_submit_label', 100);

            // Pengantar lokasi
            $table->string('location_eyebrow', 100);
            $table->string('location_heading', 150);
            $table->text('location_description');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_page_contents');
    }
};