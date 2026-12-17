<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_message_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Balasan Pesan Kontak');
            $table->longText('body');
            $table->boolean('is_default')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_message_templates');
    }
};