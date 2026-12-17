<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('navbar_contents', function (Blueprint $table) {
            $table->id();
            $table->boolean('announcement_enabled')->default(true);
            $table->string('announcement_text')->default(
                'Mitra Pengadaan Terpercaya • Denpasar, Bali'
            );
            $table->string('logo_path')->nullable();
            $table->string('logo_alt')->default('Logo PT. Lingga Saka Gumi');
            $table->string('company_name')->default('PT. Lingga Saka Gumi');
            $table->string('contact_button_label')->default('Hubungi Kami');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navbar_contents');
    }
};