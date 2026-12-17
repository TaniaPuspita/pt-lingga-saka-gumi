<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('navbar_contents', function (Blueprint $table) {
            $table->string('home_label', 80)->default('Beranda');
            $table->string('about_label', 80)->default('Tentang Kami');
            $table->string('products_label', 80)->default('Produk & Layanan');
            $table->string('gallery_label', 80)->default('Galeri');
            $table->string('contact_label', 80)->default('Kontak');
        });
    }

    public function down(): void
    {
        Schema::table('navbar_contents', function (Blueprint $table) {
            $table->dropColumn([
                'home_label',
                'about_label',
                'products_label',
                'gallery_label',
                'contact_label',
            ]);
        });
    }
};