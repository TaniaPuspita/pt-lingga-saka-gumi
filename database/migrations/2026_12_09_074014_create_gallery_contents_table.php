<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_contents', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();

            $table->string('hero_eyebrow', 100);
            $table->string('hero_title_first', 150);
            $table->string('hero_title_second', 150)->nullable();
            $table->text('hero_description');
            $table->string('hero_image');
            $table->string('hero_image_alt', 180);
            $table->string('hero_primary_label', 80);
            $table->string('hero_secondary_label', 80);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_contents');
    }
};