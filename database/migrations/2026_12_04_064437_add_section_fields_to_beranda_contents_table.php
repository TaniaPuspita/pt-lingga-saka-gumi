<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beranda_contents', function (Blueprint $table) {
            if (! Schema::hasColumn('beranda_contents', 'about_eyebrow')) {
                $table->string('about_eyebrow')->default('Tentang Kami');
            }

            if (! Schema::hasColumn('beranda_contents', 'about_title')) {
                $table->string('about_title')->default('Mitra untuk kebutuhan usaha Anda');
            }

            if (! Schema::hasColumn('beranda_contents', 'about_description')) {
                $table->text('about_description')->nullable();
            }

            if (! Schema::hasColumn('beranda_contents', 'about_image')) {
                $table->string('about_image')->nullable();
            }

            if (! Schema::hasColumn('beranda_contents', 'about_image_alt')) {
                $table->string('about_image_alt')->nullable();
            }

            if (! Schema::hasColumn('beranda_contents', 'about_button_label')) {
                $table->string('about_button_label')->default('Kenal Lebih Dekat');
            }

            if (! Schema::hasColumn('beranda_contents', 'products_eyebrow')) {
                $table->string('products_eyebrow')->default('Pilihan Produk');
            }

            if (! Schema::hasColumn('beranda_contents', 'products_title')) {
                $table->string('products_title')->default('Beragam Produk untuk Mendukung Kebutuhan');
            }

            if (! Schema::hasColumn('beranda_contents', 'products_description')) {
                $table->text('products_description')->nullable();
            }

            if (! Schema::hasColumn('beranda_contents', 'products_button_label')) {
                $table->string('products_button_label')->default('Tanya produk');
            }

            if (! Schema::hasColumn('beranda_contents', 'services_eyebrow')) {
                $table->string('services_eyebrow')->default('Layanan Kami');
            }

            if (! Schema::hasColumn('beranda_contents', 'services_title')) {
                $table->string('services_title')->default('Layanan untuk Mendukung Usaha Anda');
            }

            if (! Schema::hasColumn('beranda_contents', 'services_description')) {
                $table->text('services_description')->nullable();
            }

            if (! Schema::hasColumn('beranda_contents', 'services_button_label')) {
                $table->string('services_button_label')->default('Konsultasikan kebutuhan');
            }
        });
    }

    public function down(): void
    {
        // Kolom tidak dihapus saat rollback agar data konten tetap aman.
    }
};