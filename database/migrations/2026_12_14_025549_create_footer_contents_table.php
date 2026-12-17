<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('footer_contents', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();

            $table->text('company_description');
            $table->string('navigation_heading', 100);
            $table->string('contact_heading', 100);
            $table->string('contact_phone_label', 100);
            $table->string('contact_email_label', 100);
            $table->string('action_heading', 100);
            $table->text('action_description');
            $table->string('action_button_label', 100);
            $table->string('copyright_text', 180);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('footer_contents');
    }
};