<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_page_contents', function (Blueprint $table): void {
            // Informasi kontak yang tampil pada halaman publik
            $table->string('contact_phone', 50)->nullable();
            $table->string('contact_whatsapp', 50)->nullable();
            $table->string('contact_email', 150)->nullable();
            $table->text('contact_address')->nullable();

            // Judul kartu informasi kontak
            $table->string('contact_phone_label', 100)->nullable();
            $table->string('contact_email_label', 100)->nullable();
            $table->string('contact_address_label', 100)->nullable();

            // Label kolom formulir
            $table->string('form_name_label', 100)->nullable();
            $table->string('form_email_label', 100)->nullable();
            $table->string('form_phone_label', 100)->nullable();
            $table->string('form_subject_label', 100)->nullable();
            $table->string('form_message_label', 120)->nullable();

            // Placeholder kolom formulir
            $table->string('form_name_placeholder', 180)->nullable();
            $table->string('form_email_placeholder', 180)->nullable();
            $table->string('form_phone_placeholder', 180)->nullable();
            $table->string('form_subject_placeholder', 180)->nullable();
            $table->string('form_message_placeholder', 220)->nullable();

            // Satu pilihan subjek per baris
            $table->text('form_subject_options')->nullable();

            // Tautan lokasi khusus, jika tersedia
            $table->string('location_maps_url', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('contact_page_contents', function (Blueprint $table): void {
            $table->dropColumn([
                'contact_phone',
                'contact_whatsapp',
                'contact_email',
                'contact_address',
                'contact_phone_label',
                'contact_email_label',
                'contact_address_label',
                'form_name_label',
                'form_email_label',
                'form_phone_label',
                'form_subject_label',
                'form_message_label',
                'form_name_placeholder',
                'form_email_placeholder',
                'form_phone_placeholder',
                'form_subject_placeholder',
                'form_message_placeholder',
                'form_subject_options',
                'location_maps_url',
            ]);
        });
    }
};