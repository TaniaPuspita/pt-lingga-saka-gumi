<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_contents', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 50)->unique();

            $table->string('hero_eyebrow', 100);
            $table->string('hero_title_first', 150);
            $table->string('hero_title_second', 150);
            $table->text('hero_description');
            $table->string('hero_image')->nullable();
            $table->string('hero_image_alt', 180);
            $table->string('hero_primary_label', 80);

            $table->string('profile_eyebrow', 100);
            $table->string('profile_title', 180);
            $table->text('profile_description');
            $table->string('profile_image')->nullable();
            $table->string('profile_image_alt', 180);
            $table->string('profile_location_label', 120);

            $table->string('info_eyebrow', 120);
            $table->string('info_title', 180);
            $table->text('business_area');
            $table->text('customer_types');

            $table->string('vision_mission_eyebrow', 100);
            $table->string('vision_mission_title', 180);
            $table->text('vision_text');
            $table->text('mission_intro');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_contents');
    }
};